    $(document).ready(function () {
        tinymce.init({
            selector: 'textarea#content',
            height: 400,
            base_url: '/assets/tinymce',
            suffix: '.min',
            skin_url: '/assets/tinymce/skins/ui/oxide',
            content_css: '/assets/tinymce/skins/content/default/content.css',

            // AGAR LINK FILE GAMBAR BENAR
            relative_urls: false,
            remove_script_host: false,
            plugins: [
            'advlist', 'autolink', 'lists', 'link', 'media', 'charmap', 'preview', 'anchor',
            'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'code','help','wordcount'
            ],
            toolbar: ['undo redo | blocks fontsize | ' +
                    'bold italic underline forecolor backcolor | ',
                    'alignleft aligncenter alignright alignjustify | ' +
                    'bullist numlist outdent indent | ' +
                    'link media | ' +
                    'removeformat preview code'],
            menubar: false,
            branding: false,
            paste_as_text: true,
            images_upload_url: '{{ route("upload-image") }}', // endpoint Laravel
            automatic_uploads: true,
            images_upload_credentials: true,
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save(); // agar isi TinyMCE disalin ke textarea saat form submit
                });
            }
        });

        // Validasi manual agar error tidak muncul saat textarea hidden
        document.querySelector('form').addEventListener('submit', function (e) {
            const isi = tinymce.get('content').getContent({ format: 'text' }).trim();
            if (isi === '') {
            alert('Isi content tidak boleh kosong.');
            e.preventDefault();
            tinymce.get('content').focus();
            }
        });

    });
