{include file="common/subheader.tpl" title=__("ms_smart_description.content_genius") target="#age_verification_fields"}
{include
file="buttons/button.tpl"
but_text=__("ms_smart_description.create_description_seo")
but_meta="btn-small btn-live-edit btn-primary smart_description_seo"
but_role="action"
}

<script>
    (function (_, $) {
        $(_.doc).ready(function () {
            let redactor = '{$settings.Appearance.default_wysiwyg_editor}';
            
            $( ".smart_description_seo" ).click(function() {
                let button_text = $('.smart_description_seo').text();
                let entity = $('[name="category_data[category]"]').val();
                let keywords = $('[name="category_data[meta_keywords]"]').val();
                
                $('.smart_description_seo').text(_.tr('loading'));
                
                $.ceAjax('request', fn_url('smart_description.get_data_all'), {
                    method: 'post',
                    hidden: true,
                    data: {
                        entity_name: entity,
                        page: 'category',
                        keywords: keywords
                    },
                    callback: function(data) {
                        if(data.data && typeof data.data === 'object'){
                            // Вставка полного описания в зависимости от редактора
                            if (redactor === 'redactor2'){
                                $('#redactor-uuid-0 p').html(data.data.full_description);
                            } else if (redactor === 'tinymce'){
                                $('#elm_category_descr').html(data.data.full_description);
                            } else if (redactor === '_empty'){
                                $('#elm_category_descr').html(data.data.full_description);
                            }
                            
                            // Вставка SEO-тегов (используем .val() для текстовых полей)
                            $('#elm_category_page_title').val(data.data.title);
                            $('#elm_category_meta_description').val(data.data.description);
                        }
                        
                        // Возвращаем кнопке исходный текст
                        $('.smart_description_seo').text(button_text);
                    }
                });
            });
        })
    }(Tygh, Tygh.$));
</script>