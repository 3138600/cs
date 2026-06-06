<div style="display: flex;justify-content: end">
    {include
    file="buttons/button.tpl"
    but_text=__("ms_smart_description.create_seo")
    but_meta="btn-small btn-live-edit btn-primary smart_seo"
    but_role="action"
    }
</div>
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
            $(".smart_seo").on('click', function () {
                let button_text = $('.smart_seo').text();
                let entity = $('[name="product_data[product]"]').val();
                
                $('.smart_seo').text(_.tr('loading'));
                
                $.ceAjax('request', fn_url('smart_description.get_data'), {
                    method: 'post',
                    hidden: true,
                    data: {
                        entity_name: entity,
                        page: 'product',
                        field: 'seo'
                    },
                    callback: function (data) {
                        if (data.data) {
                            // Если вернулся объект JSON от Gemini
                            let title = (typeof data.data === 'object' && data.data.title) ? data.data.title : data.data;
                            let descr = (typeof data.data === 'object' && data.data.description) ? data.data.description : data.data;
                            
                            $('#elm_product_page_title').val(title);
                            // ИСПРАВЛЕНО: используем .val() вместо .text() для textarea
                            $('#elm_product_meta_descr').val(descr);
                        }
                        $('.smart_seo').text(button_text);
                    }
                });
            });
        })
    }(Tygh, Tygh.$));
</script>