{if $runtime.controller == 'addons' && $runtime.mode ==  'update' && $addons.ms_smart_description.status == 'A'}
    {script src="js/addons/ms_smart_description/addons.js"}
{/if}

{if $runtime.controller == 'categories' && $runtime.mode ==  'update'}
    {$redactor = $settings.Appearance.default_wysiwyg_editor};
    <script type="text/javascript">
        (function (_, $) {
            _.redactor  = '{$redactor|escape:'javascript'}';
            _.tr({
                'create_description': '{__('ms_smart_description.create_description')|escape:"javascript"}',
                'create_seo': '{__('ms_smart_description.create_seo')|escape:"javascript"}',
                'loading': '{__('ms_smart_description.loading')|escape:"javascript"}'
            })
        }(Tygh, Tygh.$));
    </script>
    {script src="js/addons/ms_smart_description/categories.js"}
{/if}
