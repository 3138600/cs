(function (_, $) {
    $(_.doc).ready(function () {
        $.ceAjax('request', fn_url('smart_description.get_balance_requests'), {
            method: 'get',
            hidden: true,
            data: {
                domain: fn_url('/'),
            },
            callback: function (data) {
                if (data.requests) {
                    $('.ms_smart_description_balance_requests').text(data.requests)
                }
            }
        });
    })
}(Tygh, Tygh.$));