<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Str;

class LaboratorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $laboratories = [
            [
                'name' => 'Laboratório Computação Aplicada e Mobilidade Elétrica',
                'acronym' => 'LCAME',
                'slug' => Str::slug('Laboratório Computação Aplicada e Mobilidade Elétrica'),
                'content' => '<ol><li>Estudos de implanta&ccedil;&atilde;o de Gera&ccedil;&atilde;o Distribu&iacute;da: Sistemas Fotovoltaicos, E&oacute;licos, entre outros;</li><li>Estudos para viabiliza&ccedil;&atilde;o de Mobilidade El&eacute;trica por Cooperativas, Empresas, Ind&uacute;strias, etc.;</li><li>Impactos da Mobilidade El&eacute;trica em Sistemas El&eacute;tricos de Distribui&ccedil;&atilde;o de Energia El&eacute;trica;</li><li>An&aacute;lises T&eacute;cnicas de : Esta&ccedil;&otilde;es de Recarga El&eacute;trica; Armazenamento de Energia; Inversores/ Retificadores/ Controladores de Carga;</li><li>An&aacute;lises com Intelig&ecirc;ncia Computacional de viabilidade de infraestrutura urbana na implanta&ccedil;&atilde;o de Mobilidade El&eacute;trica.</li></ol><h4 class="section-title mt-5 mb-4"><span style="text-decoration: underline; color: #2dc26b;"><span style="font-size: 18pt;">Respons&aacute;veis</span></span></h4><div class="mb-4"><em>Prof.&ordf; Dr.&ordf; Maria Em&iacute;lia de Lima Tostes</em><br><em>Prof. Dr. Ubiratan Holanda Bezerra</em></div>',
            ],
            [
                'name' => 'Laboratório de Concepção e Análise de Dispositivos Elétricos',
                'acronym' => 'LCADE',
                'slug' => Str::slug('Laboratório de Concepção e Análise de Dispositivos Elétricos'),
                'content' => '<ol><li>Desenvolvimento de dispositivos para monitoramento;</li><li>Sensoriamento de corrente, temperatura e umidade de motor de indu&ccedil;&atilde;o trif&aacute;sico;</li><li>Sistema de Ilumina&ccedil;&atilde;o Automatizado - Smart Home;</li><li>An&aacute;lise Multif&iacute;sica de Equipamentos de Sistemas El&eacute;tricos de Pot&ecirc;ncia - SEP;</li><li>Modelo de Elementos Finitos 2D e 3D do motor de indu&ccedil;&atilde;o trif&aacute;sico e Modelo de Elementos Finitos 3D de Transformador Monof&aacute;sico;</li><li>Desenvolvimento de Aplicativos.</li></ol><h4 class="section-title mt-5 mb-4"><span style="text-decoration: underline; color: #2dc26b;"><span style="font-size: 18pt;">Respons&aacute;veis</span></span></h4><div class="mb-4"><em>Prof. Dr. Wellington da Silva Fonseca</em><br><em>Eng. MSc. Carlos Eduardo Rodrigues</em></div>',
            ],
            [
                'name' => 'Laboratório de Desempenho e Inovação em Materiais',
                'acronym' => 'LADIM',
                'slug' => Str::slug('Laboratório de Desempenho e Inovação em Materiais'),
                'content' => '<p>O LADIM ser&aacute; coordenado pela Prof.&ordf; Dra. Luciana Queiroz (<a href="https://www.linkedin.com/in/luciana-queiroz-b11ab3114/">Luciana Queiroz</a>) e contar&aacute; com um time de pesquisadores da &aacute;rea de Engenharia Civil. Em breve compartilharemos mais informa&ccedil;&otilde;es sobre o LADIM</p><p>&nbsp;</p><h4 class="section-title mt-5 mb-4"><span style="text-decoration: underline; color: #2dc26b;"><span style="font-size: 18pt;">Respons&aacute;veis</span></span></h4><div class="mb-4"><em>Prof.&ordf; Dra. Luciana Queiroz</em></div>',
            ],
            [
                'name' => 'Laboratório de Eficiência Energética em Sistemas Motrizes',
                'acronym' => 'LABMOTRIZ',
                'slug' => Str::slug('Laboratório de Eficiência Energética em Sistemas Motrizes'),
                'content' => '<ol><li>Diagn&oacute;stico impactos da qualidade de energia el&eacute;trica em sistemas industriais com larga utiliza&ccedil;&atilde;o de motores el&eacute;tricos;</li><li>Diagn&oacute;stico de efici&ecirc;ncia energ&eacute;tica em instala&ccedil;&otilde;es industriais;</li><li>Estudos de substitui&ccedil;&atilde;o de motores a combust&atilde;o por motores el&eacute;tricos em embarca&ccedil;&otilde;es de forma geral;</li><li>Forma&ccedil;&atilde;o de uma rede nacional de motores el&eacute;tricos para ind&uacute;strias;</li><li>Eficientiza&ccedil;&atilde;o das principais cargas mec&acirc;nicas industriais.</li></ol><h4 class="section-title mt-5 mb-4"><span style="text-decoration: underline; font-size: 18pt; color: #2dc26b;">Respons&aacute;veis</span></h4><div class="mb-4"><em>Prof. Dr. Edson Ortiz de Matos</em><br><em>Eng. MSc. Carlos Eduardo Rodrigues</em><br><em>Eng. Msc. &Aacute;thila Santos de Lima</em></div>',
            ],
            [
                'name' => 'Laboratório de Instalações Elétricas',
                'acronym' => 'LIE',
                'slug' => Str::slug('Laboratório de Instalações Elétricas'),
                'content' => '<ol><li>Elabora&ccedil;&atilde;o de projetos de instala&ccedil;&otilde;es el&eacute;tricas de alta e baixa tens&atilde;o;</li><li>Realiza&ccedil;&atilde;o de diagn&oacute;stico de efici&ecirc;ncia energ&eacute;tica em edifica&ccedil;&otilde;es constru&iacute;das;</li><li>Identifica&ccedil;&atilde;o e an&aacute;lise dos potenciais de redu&ccedil;&atilde;o dos custos com a energia el&eacute;trica em unidades consumidoras;</li><li>Elabora&ccedil;&atilde;o de projetos el&eacute;tricos de pr&eacute;dios comerciais, de servi&ccedil;os e p&uacute;blicos de acordo com o Regulamento T&eacute;cnico da Qualidade (RTQ-C) e a Instru&ccedil;&atilde;o Normativa Inmetro n&ordm;42 (INI-C).</li></ol><h4 class="section-title mt-5 mb-4"><span style="text-decoration: underline; color: #2dc26b;"><span style="font-size: 18pt;">Respons&aacute;veis</span></span></h4><div class="mb-4"><em>Prof.&ordf; Dr.&ordf; Carminda C&eacute;lia Moura de Moura Carvalho</em><br><em>Prof. Dr. Edson Ortiz de Matos</em></div>',
            ],
            [
                'name' => 'Laboratório de Modelagem e Simulação de Sistemas Elétricos e Termo Energéticos',
                'acronym' => 'LABSIM',
                'slug' => Str::slug('Laboratório de Modelagem e Simulação de Sistemas Elétricos e Termo Energéticos'),
                'content' => '<ol><li>Estudos de fluxo de carga, curto-circuito, estabilidade, transit&oacute;rios eletromagn&eacute;ticos, harm&ocirc;nicos, etc;</li><li>Estudos de integra&ccedil;&atilde;o da gera&ccedil;&atilde;o distribu&iacute;da;</li><li>An&aacute;lise de dist&uacute;rbios e qualidade da energia el&eacute;trica;</li><li>Controle de tens&atilde;o;</li><li>An&aacute;lises em sistemas de distribui&ccedil;&atilde;o de energia el&eacute;trica;</li><li>An&aacute;lises em sistemas de transmiss&atilde;o de energia el&eacute;trica;</li><li>An&aacute;lises em Smart grids.</li></ol><h4 class="section-title mt-5 mb-4"><span style="text-decoration: underline; color: #2dc26b;"><span style="font-size: 18pt;">Respons&aacute;veis</span></span></h4><div class="mb-4"><em>Prof. Dr. Ubiratan Holanda Bezerra</em><br><em>Eng. MSc. Carlos Eduardo Rodrigues</em></div>',
            ],
            [
                'name' => 'Laboratório de Qualidade da Energia Elétrica',
                'acronym' => 'LABQUALI',
                'slug' => Str::slug('Laboratório de Qualidade da Energia Elétrica'),
                'content' => '<ol><li>Diagn&oacute;stico da qualidade de energia el&eacute;trica em Edifica&ccedil;&otilde;es Comerciais, residenciais, industriais, do poder p&uacute;blico e etc.;</li><li>Diagn&oacute;stico da qualidade de energia el&eacute;trica em sistemas de distribui&ccedil;&atilde;o, transmiss&atilde;o e gera&ccedil;&atilde;o de energia e em subesta&ccedil;&otilde;es;</li><li>An&aacute;lise de dist&uacute;rbios relacionados &agrave; qualidade da energia el&eacute;trica;</li><li>An&aacute;lise de Suportabilidade de Dispositivos El&eacute;tricos;</li><li>Verifica&ccedil;&atilde;o de pontos quentes nas instala&ccedil;&otilde;es utilizando medidores de temperatura infravermelho.</li></ol><h4 class="section-title mt-5 mb-4"><span style="text-decoration: underline; color: #2dc26b;"><span style="font-size: 18pt;">Respons&aacute;veis</span></span></h4><div class="mb-4"><em>Prof. Dr. Thiago Mota Soares</em><br><em>Prof.&ordf; Dr.&ordf; Maria Em&iacute;lia de Lima Tostes</em></div>',
            ],

        ];

        foreach ($laboratories as $content) {
            Laboratory::updateOrCreate(
                ['acronym' => $content['acronym']],
                [
                    'name' => $content['name'],
                    'slug' => $content['slug'],
                    'content' => $content['content'],
                ]
            );
        }
    }
}
