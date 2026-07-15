<div class="error404 wrap">
    <div id="wrap">
        {html_widget type="admin.wordsearch" text="{t key='error.404_title'}"}
        <div id="main-content">
            <h1>{t key='error.404_heading'}</h1>
            <p>{t key='error.404_text1'}</p>
            <p>{t key='error.404_text2'}</p>
        </div>
    </div>
</div>

<!--h1>Uh, Oh!</h1>
<h3>Seems that the page you are looking for doesn't exist!</h3>
<hr/>
<h2>Message</h2>
<pre>{$Response->getMessage()}</pre-->

<script type="text/javascript">
$(function () {
    var liWidth = $(".error404 li").css("width");
    $(".error404 li").css("height", liWidth);
    $(".error404 li").css("lineHeight", liWidth);
    var totalHeight = $(".error404 #wordsearch").css("width");
    $(".error404 #wordsearch").css("height", totalHeight);
});
causeRepaintsOn = $(".error404 h1, .error404 h2, .error404 h3, .error404 p");
$(window).resize(function () {
    causeRepaintsOn.css("z-index", 1);
});
$(window).on('resize', function () {
    var liWidth = $(".error404 .one").css("width");
    $(".error404 li").css("height", liWidth);
    $(".error404 li").css("lineHeight", liWidth);
    var totalHeight = $(".error404 #wordsearch").css("width");
    $(".error404 #wordsearch").css("height", totalHeight);
});

$(document.body).ready(function() {
    $('.wrapper.wrapper-content').css('background-color','#335B67 !important');
});


</script>