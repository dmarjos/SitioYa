<div class="error500 wrap">
    <div id="wrap">
        {html_widget type="front.wordsearch" text="500 error interno del servidor"}
        <div id="main-content">
            <h1>Se ha producido un error interno.</h1>
            <p>Lamentablemente la p&aacute;gina que has intentado acceder no funciona correctamente.</p>
            <p>&Eacute;sto puede deberse a varios motivos, por favor aguarda unos minutos y vuelve a intentarlo</p>
            {if Configure::read('Debug.Level')>=5}
            <b>Status Code:</b>{$Response->getCode()}<br/>
            <b>Message:</b>{$Response->getMessage()}<br/>
            <hr/>
            <pre>
            {print_r(debug_backtrace(),true)}
            </pre>
            {/if}            
        </div>
    </div>
</div>

<script type="text/javascript">
$(function () {
    var liWidth = $(".error500 li").css("width");
    $(".error500 li").css("height", liWidth);
    $(".error500 li").css("lineHeight", liWidth);
    var totalHeight = $(".error500 #wordsearch").css("width");
    $(".error500 #wordsearch").css("height", totalHeight);
});
causeRepaintsOn = $(".error500 h1, .error500 h2, .error500 h3, .error500 p");
$(window).resize(function () {
    causeRepaintsOn.css("z-index", 1);
});
$(window).on('resize', function () {
    var liWidth = $(".error500 .one").css("width");
    $(".error500 li").css("height", liWidth);
    $(".error500 li").css("lineHeight", liWidth);
    var totalHeight = $(".error500 #wordsearch").css("width");
    $(".error500 #wordsearch").css("height", totalHeight);
});

$(document.body).ready(function() {
    $('.wrapper.wrapper-content').css('background-color','#335B67 !important');
});
</script>
