(function ($) {
    'use strict';

    $(function () {
        $(document).on('click', '.ap100-media-upload', function (event) {
            event.preventDefault();

            const button = $(this);
            const target = button.data('target');
            const preview = button.data('preview');
            const multiple = String(button.data('multiple')) === '1';

            const frame = wp.media({
                title: multiple ? 'Выберите изображения' : 'Выберите изображение',
                button: {
                    text: multiple ? 'Добавить' : 'Выбрать'
                },
                multiple: multiple,
                library: {
                    type: 'image'
                }
            });

            frame.on('select', function () {
                const selection = frame.state().get('selection');
                const ids = [];
                let html = '';

                selection.each(function (attachment) {
                    const data = attachment.toJSON();

                    ids.push(data.id);

                    const thumb = data.sizes && data.sizes.thumbnail
                        ? data.sizes.thumbnail.url
                        : (data.sizes && data.sizes.medium
                            ? data.sizes.medium.url
                            : data.url);

                    html += '<img src="' + thumb + '" alt="" style="width:90px;height:70px;object-fit:cover;">';
                });

                $(target).val(ids.join(','));
                $(preview).html(html);
            });

            frame.open();
        });

        $(document).on('click', '.ap100-media-clear', function (event) {
            event.preventDefault();

            const target = $(this).data('target');
            const preview = $(this).data('preview');

            $(target).val('');
            $(preview).empty();
        });
    });
})(jQuery);