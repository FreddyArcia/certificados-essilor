(function ($){
    "use strict";
    const btn_form_login=document.getElementById('login-form-btn');

    function login(){
        form=$(btn_form_login.form);
        objValidator=form.validate();
        if(form.valid()){
            $(btn_form_login).button('loading');
            setTimeout(()=>{
                window.location.href=baseUrl+'dashboard'
            },1000)

        }
    }

    btn_form_login.addEventListener('click',login,true);

}(jQuery));
