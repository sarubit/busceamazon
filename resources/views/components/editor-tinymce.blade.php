@props([
    'height' => 600,
    'width' => '100%',
    'editorId' => 'textarea#editor',
])

@push('scripts')
    <script src="https://cdn.tiny.cloud/1/5vc9uaxj4f88wnsurti1r12pedchwlnt3wr5zty327ub8ef2/tinymce/7/tinymce.min.js"
        referrerpolicy="origin"></script>
    <x-alert />
    <script>
        tinymce.init({
            selector: '{{ $editorId }}',
            height: '{{ $height }}',
            width: '{{ $width }}',
            language: '{{ env('APP_LOCALE') }}',
            branding: false,
            plugins: [
                'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image', 'link', 'lists', 'media',
                'searchreplace', 'table', 'visualblocks', 'wordcount',
            ],
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
            tinycomments_mode: 'embedded',
            images_upload_url: '{{ route('image.upload') }}',
            relative_urls: false,
            body_class: 'prose p-2 max-w-none',
            content_css: [
                '{{ Vite::asset('resources/css/app.css') }}'
            ],
        });
    </script>
@endpush
