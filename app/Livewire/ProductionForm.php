<?php

namespace App\Livewire;

use App\Http\Requests\ProductionRequest;
use App\Models\AcademicDocument;
use App\Models\Author;
use App\Models\ConferenceArticle;
use App\Models\JournalArticle;
use App\Models\Production;
use App\Models\ProductionType;
use App\Models\SoftwarePatentRegistration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ProductionForm extends Component
{
    #[Validate]
    public $production_type, $title, $link, $abstract, $date, $authors = [];
    #[Validate]
    public $author, $author_lattes, $supervisor, $supervisor_lattes, $registration_number;
    #[Validate]
    public $co_supervisor, $co_supervisor_lattes, $journal, $issn, $conference;
    public $productionTypes;
    public $productionId;

    public function mount($productionId = null)
    {
        $this->productionTypes = ProductionType::all();

        if ($productionId) {
            // Caso exista uma produção
            $production = Production::find($productionId);
            $this->productionId = $production->id;

            // Preenche os dados da produção
            $this->production_type = $production->production_type_id;
            $this->title = $production->title;
            $this->link = $production->link;
            $this->abstract = $production->abstract;
            $this->date = $production->date;

            // Carregar dados específicos da produção com base no tipo
            $this->loadProductionDetails($production);
        }
    }

    public function rules()
    {
        $rules = (new ProductionRequest())->rules();

        if ($this->production_type == 1) {
            $rules['journal'] = ['required', 'string', 'min:3', 'max:255'];
            $rules['issn'] = ['required', 'regex:/^\d{4}-\d{4}|\d{7}[0-9X]$/'];
            $rules['authors.*'] = ['required', 'string'];
        }

        if ($this->production_type == 2) {
            $rules['conference'] = ['required', 'string'];
            $rules['authors.*'] = ['required', 'string'];
        }

        if (in_array($this->production_type, [3, 4, 5])) {
            $rules['author'] = ['required', 'string'];
            $rules['supervisor'] = ['required', 'string'];
            $rules['supervisor_lattes'] = ['nullable', 'string'];
            $rules['co_supervisor'] = ['nullable', 'string'];
            $rules['co_supervisor_lattes'] = ['nullable', 'string'];
        }

        if (in_array($this->production_type, [6, 7])) {
            $rules['registration_number'] = ['required', 'string'];
            $rules['authors.*'] = ['required', 'string'];
        }

        return $rules;
    }

    public function save()
    {
        $this->validate();
        DB::beginTransaction();

        try {
            if ($this->productionId) {
                // Edita a produção existente
                $production = Production::findOrFail($this->productionId);
                $production->update([
                    'production_type_id' => $this->production_type,
                    'title' => $this->title,
                    'slug' => Str::slug($this->title),
                    'link' => $this->link,
                    'abstract' => $this->abstract,
                    'date' => $this->date,
                ]);
            } else {
                // Cria uma nova produção
                $production = Production::create([
                    'production_type_id' => $this->production_type,
                    'title' => $this->title,
                    'slug' => Str::slug($this->title),
                    'link' => $this->link,
                    'abstract' => $this->abstract,
                    'date' => $this->date,
                ]);
            }

            // Atualiza ou cria autores
            $this->updateAuthors($production);

            // Atualizar registros específicos para cada tipo de produção
            $this->updateProduction($production);

            DB::commit();

            $this->resetExcept('productionTypes');

            return redirect(route('admin.show.productions', $production->id))->with('success', 'Produção salva com sucesso.');

        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Erro ao salvar a produção: ' . $e->getMessage());
        }
    }

    public function updateAuthors(Production $production)
    {
        // Cria uma lista de IDs dos autores que estão na produção
        $authorIds = [];

        // Para Artigos de periódicos ou conferências, registros de software e patents
        if (in_array($this->production_type, [1, 2, 6, 7])) {
            foreach ($this->authors as $authorData) {
                // Verifica se o autor já existe no banco
                $author = Author::firstOrCreate(['name' => $authorData]);

                // Adiciona o ID do autor à lista de IDs de autores
                $authorIds[] = $author->id;
            }

            // Sincroniza autores, removendo qualquer autor que não está mais na lista
            $production->authors()->sync($authorIds);
        }

        // Para Documentos acadêmicos
        if (in_array($this->production_type, [3, 4, 5])) {
            $author = Author::firstOrCreate(['name' => $this->author, 'lattes' => $this->author_lattes]);

            // Sincroniza o autor com a produção
            $production->authors()->sync([$author->id]);
        }
    }

    public function updateProduction(Production $production)
    {
        if ($this->production_type == 1) { // Artigo de periódico
            $journal = JournalArticle::updateOrCreate(
                ['production_id' => $production->id],
                ['journal' => $this->journal, 'issn' => $this->issn]
            );
        }

        if ($this->production_type == 2) { // Artigo de conferência
            $conference = ConferenceArticle::updateOrCreate(
                ['production_id' => $production->id],
                ['conference' => $this->conference]
            );
        }

        if (in_array($this->production_type, [3, 4, 5])) { // Documentos acadêmicos
            $academicDocument = AcademicDocument::updateOrCreate(
                ['production_id' => $production->id],
                [
                    'supervisor' => $this->supervisor,
                    'supervisor_lattes' => $this->supervisor_lattes,
                    'co_supervisor' => $this->co_supervisor,
                    'co_supervisor_lattes' => $this->co_supervisor_lattes
                ]
            );
        }

        if (in_array($this->production_type, [6, 7])) { // Registros de softwares e patentes
            $softwarePatentRegistration = SoftwarePatentRegistration::updateOrCreate(
                ['production_id' => $production->id],
                [
                    'registration_number' => $this->registration_number,
                ]
            );
        }
    }

    public function loadProductionDetails($production)
    {
        if ($production->production_type_id == 1) { // Artigo de periódico
            $journal = $production->journalArticle;
            $this->journal = $journal->journal;
            $this->issn = $journal->issn;
        }

        if ($production->production_type_id == 2) { // Artigo de conferência
            $conference = $production->conferenceArticle;
            $this->conference = $conference->conference;
        }

        if (in_array($production->production_type_id, [3, 4, 5])) { // Documentos acadêmicos
            $academicDoc = $production->academicDocument;
            $this->author = $production->authors->first()->name;
            $this->author_lattes = $production->authors->first()->lattes;
            $this->supervisor = $academicDoc->supervisor;
            $this->supervisor_lattes = $academicDoc->supervisor_lattes;
            $this->co_supervisor = $academicDoc->co_supervisor;
            $this->co_supervisor_lattes = $academicDoc->co_supervisor_lattes;
        }

        if (in_array($production->production_type_id, [6, 7])) { // Registros de softwares e patentes
            $softwarePatentRegistration = $production->softwarePatentRegistration;
            $this->registration_number = $softwarePatentRegistration->registration_number;
        }

        $this->authors = $production->authors->pluck('name')->toArray();
    }

    public function addAuthor()
    {
        $this->authors[] = '';
    }

    public function removeAuthor($index)
    {
        unset($this->authors[$index]);
        $this->authors = array_values($this->authors);
    }

    public function render()
    {
        return view('livewire.production-form');
    }
}
