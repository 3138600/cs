{include file="common/subheader.tpl" title=__("ms_smart_description.content_genius") target="#age_verification_fields"}
{include
    file="buttons/button.tpl"
    but_text=__("ms_smart_description.create_description_seo")
    but_meta="btn-small btn-live-edit btn-primary smart_description_seo"
    but_role="action"
}

<div class="control-group">
    <label class="control-label" for="elm_ai_custom_prompt">{__("ms_smart_description.custom_prompt")}:</label>
    <div class="controls">
        <textarea id="elm_ai_custom_prompt" name="product_data[ai_custom_prompt]" cols="55" rows="4" class="input-large">{$product_data.ai_custom_prompt}</textarea>
        <p class="muted">{__("ms_smart_description.custom_prompt_desc")}</p>
    </div>
</div>

<script>
    (function (_, $) {
        $(_.doc).ready(function () {
            let redactor = '{$settings.Appearance.default_wysiwyg_editor}';
            
            $( ".smart_description_seo" ).click(function() {
                let button_text = $('.smart_description_seo').text();
                let entity = $('[name="product_data[product]"]').val();
                
                $('.smart_description_seo').text(_.tr('loading'));
                
                $.ceAjax('request', fn_url('smart_description.get_data_all'), {
                    method: 'post',
                    hidden: true,
                    data: {
                        entity_name: entity,
                        page: 'product'
                    },
                    callback: function(data) {
                        if(data.data && typeof data.data === 'object'){
                            // Вставка описания в редактор
                            let content = data.data.full_description;
                            
                            if (redactor === 'redactor2'){
                                $('#redactor-uuid-0 p').html(content);
                            } else if (redactor === 'tinymce'){
                                $('#elm_product_full_descr').html(content);
                            } else if (redactor === '_empty'){
                                $('#elm_product_full_descr').html(content);
                            }
                            
                            // Вставка SEO-данных (исправлено на .val() для textarea)
                            $('#elm_product_page_title').val(data.data.title);
                            $('#elm_product_meta_descr').val(data.data.description);
                        }
                        
                        $('.smart_description_seo').text(button_text);
                    }
                });
            });
        })
    }(Tygh, Tygh.$));
</script>