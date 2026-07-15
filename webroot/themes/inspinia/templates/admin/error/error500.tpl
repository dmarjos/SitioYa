<div class="error500 wrap">
    <div id="wrap">
        {html_widget type="admin.wordsearch" text="{t key='error.500_title'}"}
        <div id="main-content">
            <h1>{t key='error.500_heading'}</h1>
            <p>{t key='error.500_text1'}</p>
            <p>{t key='error.500_text2'}</p>
            {if Configure::read('Debug.Level')>=5}
            <b>{t key='error.status_code'}</b>{$Response->getCode()}<br/>
            <b>{t key='error.message_label'}</b>{$Response->getMessage()}<br/>
            <hr/>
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
