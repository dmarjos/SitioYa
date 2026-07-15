
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{Configure::read("Web.SiteName")} | {t key='auth.login_title'}</title>

    <script src="{Koshkil::getLink('/js/plugins/jquery/jquery-2.1.1.js')}"></script>
    <link href="{Koshkil::getLink('/css/bootstrap.min.css')}" rel="stylesheet">
    <link href="{Koshkil::getLink('/css/plugins/toastr/toastr.min.css')}" rel="stylesheet">
    <link href="{Koshkil::getThemePath('css/style.css')}" rel="stylesheet" />
    <link href="{Koshkil::getThemePath('css/animate.css')}" rel="stylesheet">
</head>

<body class="white-bg">
	<div class="container"><div class="row"><div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3 text-center">
        <div class="middle-box text-center loginscreen animated fadeInDown">
            <div>
                <div class="clear30"></div>
                <form class="m-t" role="login-form" method="POST" action="{Configure::read("PHP_SELF")}">
                    <htmlgroup data-role="login">
                        <div class="form-group">
                            <input data-message="{t key='auth.username_placeholder'}" type="text" class="form-control" placeholder="{t key='auth.username_or_email'}" name="email" required="">
                        </div>
                        <div class="form-group">
                            <input data-message="{t key='auth.password_placeholder'}" type="password" class="form-control" placeholder="{t key='password'}" name="password" required="">
                        </div>
                        <div class="clear15"></div>
                    </htmlgroup>
                    <htmlgroup data-role="mfa" class="hidden">
                        <div class="form-group">
                            <input data-message="{t key='auth.mfa_placeholder'}" type="text" class="form-control" placeholder="{t key='auth.mfa_pin'}" name="mfa_pin" required="">
                        </div>
                        <div class="clear15"></div>
                    </htmlgroup>
                    <div class="clear15"></div>
                    <button type="submit" class="btn btn_emp btn-success full-width m-b">{t key='auth.login_button'}</button>
                    <div class="clear10"></div>
                    <a href="#" data-toggle="modal" data-target="#restablecer-password" class="color_gris"><small>{t key='auth.forgot_password_link'}</small></a>
                </form>
                <div class="clear30"></div>
                <p class="m-t"> <small>{Configure::read('Web.SiteName')} &copy; {date('Y')}<br /></p>
            </div>
        </div>
	</div></div></div>

    <div class="modal inmodal fade" id="restablecer-password" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">{t key='close'}</span></button>
                    <h4 class="modal-title" id="titulo">{t key='modal.reset_password_title'}</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="col-sm-12 no-padding"><input data-message="{t key='auth.email_placeholder'}" type="text" name="email" id="email" class="form-control" value="" placeholder="{t key='auth.email_placeholder'}"></div>
                        <div class="clear15"></div>
                        <div class="col-sm-12 no-padding text-right"><button type="button" id="reset-pwd" class="btn btn-success ">{t key='auth.send_reset_link'}</button></div>
                        <div class="clear"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mainly scripts -->
    <script src="{Koshkil::getLink('/js/plugins/bootstrap/bootstrap.min.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/toastr/toastr.min.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/koshkil/core.js')}"></script>
    <script src="{Koshkil::getLink('/js/admin/login.js')}"></script>

    {if Configure::read('error_message')}
    <script>
        $(document).ready(function() {
    	    toastr.error('{Configure::read('error_message')}');
        });
    </script>
    {/if}
    {if Configure::read('success_message')}
    <script>
        $(document).ready(function() {
    	    toastr.success('{Configure::read('success_message')}');
        });
    </script>
    {/if}
</body>

</html>
