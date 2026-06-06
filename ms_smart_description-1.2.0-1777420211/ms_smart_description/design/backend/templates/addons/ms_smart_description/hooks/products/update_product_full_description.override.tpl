<div class="control-group cm-no-hide-input">
    <label class="control-label" for="elm_product_full_descr">{__("full_description")}:</label>
    <div class="controls">
        {include file="buttons/update_for_all.tpl"
        display=$show_update_for_all
        object_id="full_description"
        name="update_all_vendors[full_description]"
        component="products.full_description"
        }
        <textarea id="elm_product_full_descr"
                  name="product_data[full_description]"
                  cols="55"
                  rows="8"
                  class="cm-wysiwyg input-large"
                  data-ca-is-block-manager-enabled="{fn_check_view_permissions("block_manager.block_selection", "GET")|intval}"
        >{$product_data.full_description}</textarea>

        {if $view_uri}
            {include
            file="buttons/button.tpl"
            but_href="customization.update_mode?type=live_editor&status=enable&frontend_url={$view_uri|urlencode}{if "ULTIMATE"|fn_allowed_for}&switch_company_id={$product_data.company_id}{/if}"
            but_text=__("edit_content_on_site")
            but_role="action"
            but_meta="btn-small btn-live-edit cm-post"
            but_target="_blank"}
        {/if}
        {include
        file="buttons/button.tpl"
        but_text=__("ms_smart_description.create_description")
        but_meta="btn-small btn-live-edit btn-primary smart_descr"
        but_role="action"
        }
    </div>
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
            let redactor = '{$settings.Appearance.default_wysiwyg_editor}';
            
            $( ".smart_descr" ).click(function() {
                let button_text = $('.smart_descr').text();
                let entity = $('[name="product_data[product]"]').val();
                
                $('.smart_descr').text(_.tr('loading'));
                
                $.ceAjax('request', fn_url('smart_description.get_data'), {
                    method: 'post',
                    hidden: true,
                    data: {
                        entity_name: entity,
                        page: 'product',
                        field: 'description'
                    },
                    callback: function(data) {
                        if(data.data) {
                            // Безопасное извлечение текста: если пришел объект JSON - берем full_description, иначе используем как строку
                            let content = (typeof data.data === 'object' && data.data.full_description) ? data.data.full_description : data.data;
                            
                            if (redactor === 'redactor2'){
                                $('#redactor-uuid-0 p').html(content);
                            } else if (redactor === 'tinymce'){
                                $('#elm_product_full_descr').html(content);
                            } else if (redactor === '_empty'){
                                $('#elm_product_full_descr').html(content);
                            }
                        }
                        $('.smart_descr').text(button_text);
                    }
                });
            });
        })
    }(Tygh, Tygh.$));
</script>
