<section id="header-bottom">
  <div class="container">
    <div class="row">       
      <!--menu starts-->
      <div class="col-md-8">
        <div id="smoothmenu" class="ddsmoothmenu">
          <ul>
          	{foreach $menu as $opcion}
            <li><a href="{$opcion.link|default:"#"}"{if $opcion.status=="open"} class="selected"{/if}>{$opcion.text}</a>{if $opcion.options}
            <ul>
          	{foreach $opcion.options as $subopcion}
            <li><a href="{$subopcion.link|default:"#"}">{$subopcion.text}</a></li>
          	{/foreach}
            </ul>
            {/if}</li>
            {/foreach}
          </ul>
        </div>
        <!-- <a href="{Koshkil::getLink("/entrar")}" class="mybtn">Entrar</a> -->
        </div>
      <!-- menu ends --> 
      <!-- call / mail starts -->
      <div class="col-md-4">
        <ul class="inline-right">
          <li><img src="{Koshkil::getThemePath("/img/icons/icon-mail.png")}" alt="icon" width="25"></li>
          <li>
            <h4 class="heading-styled text-right"><small>Querés ser parte de nuestra comunidad?<br/><a href="mailto:unirme@puebloesther.com">unirme@puebloesther.com</a></small> <!--span><a href="/soporte" title="Accede a nuestra sección de soporte">Sección de soporte a clientes</a></span--></h4>
          </li>
        </ul>
      </div>
      <!-- call / mail ends -->
    </div>
  </div>
</section>
<!-- Aca Abajo apareceran las comillas -->