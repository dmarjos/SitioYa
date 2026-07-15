<section id="content">
  	<div class="container">
	    <div class="row">
			{include file="blocks/menu_guia.tpl"}      
			<div class="col-md-9">
				{foreach $negocios as $negocio}
					{include file="blocks/guia_calles/negocio_guia.tpl"}
				{/foreach}
		    </div>
	    </div>
	</div>
</section>