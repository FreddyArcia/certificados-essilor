let now = moment();
(function (){
    $('#start_date').datetimepicker({
        format:'Y/m/d',
        timepicker:false,
    });
    $('#end_date').datetimepicker({
        format:'Y/m/d',
        timepicker:false,
        onShow: function (ct) {
            this.setOptions({
                minDate: $('#start_date').val() ? $('#start_date').val() : false,
            })
        },
    });
})(jQuery)
let reports={
    submit:function ($obj){
        window.form=$($obj.form);
        window.objValidator=window.form.validate();
        if(window.form.valid()){
            window.form.submit();
        }
    },
}
