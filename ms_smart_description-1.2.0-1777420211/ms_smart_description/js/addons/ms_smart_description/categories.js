(function (_, $) {
    $(_.doc).ready(function () {
        let inputDescription = $("#elm_category_descr").parents('.controls');
        let inputSeo = $('#acc_seo');

        let btn = $('<a class="btn btn-default btn-live-edit btn-primary smart_descr"></a>');
        let btnSeo = $('<a style="margin-top: 0;" class="btn btn-default btn-live-edit btn-primary smart_seo"></a>');
        let wrapBtnSeo = $('<div style="display: flex;justify-content: end;"></div>');
        
        inputDescription.append(btn);
        btn.append(_.tr('create_description'));
        btnSeo.append(_.tr('create_seo'));
        wrapBtnSeo.append(btnSeo);
        inputSeo.append(wrapBtnSeo);

        let keywords = $('[name="category_data[meta_keywords]"]').val();

        // Генерация описания
        $(".smart_descr").on('click', function () {
            let redactor = _.redactor;
            let button_text = $('.smart_descr').text();
            let entity = $('[name="category_data[category]"]').val();
            
            $(".smart_descr").text(_.tr('loading'));
            
            $.ceAjax('request', fn_url('smart_description.get_data'), {
                method: 'post',
                hidden: true,
                data: {
                    entity_name: entity,
                    page: 'category',
                    category_id: $('[name="category_data[category_id]"]').val(), // Добавлено для custom prompt
                    field: 'description',
                    keywords: keywords
                },
                callback: function (data) {
                    if (data.data) {
                        let content = (typeof data.data === 'object' && data.data.full_description) ? data.data.full_description : data.data;
                        
                        if (redactor === 'redactor2'){
                            $('#redactor-uuid-0 p').html(content);
                        } else if (redactor === 'tinymce'){
                            $('#elm_category_descr').html(content);
                        } else if (redactor === '_empty'){
                            $('#elm_category_descr').html(content);
                        }
                    }
                    $('.smart_descr').text(button_text);
                }
            });
        });

        // Генерация SEO
        $(".smart_seo").on('click', function () {
            let button_text = $('.smart_seo').text();
            let entity = $('[name="category_data[category]"]').val();
            
            $('.smart_seo').text(_.tr('loading'));
            
            $.ceAjax('request', fn_url('smart_description.get_data'), {
                method: 'post',
                hidden: true,
                data: {
                    entity_name: entity,
                    page: 'category',
                    category_id: $('[name="category_data[category_id]"]').val(), // Добавлено для custom prompt
                    field: 'seo',
                    keywords: keywords
                },
                callback: function (data) {
                    if (data.data) {
                        $('#elm_category_page_title').val(data.data.title);
                        // ИСПРАВЛЕНО: используем .val() вместо .text()
                        $('#elm_category_meta_description').val(data.data.description);
                    }
                    $('.smart_seo').text(button_text);
                }
            });
        });
    })
}(Tygh, Tygh.$));