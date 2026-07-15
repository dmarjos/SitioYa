<nav class="navbar-default navbar-static-side" role="navigation">
    <div class="sidebar-collapse">
        <ul class="nav metismenu" id="side-menu">
            <li class="nav-header{if $usuario->impersonated} impersonated{/if}">
                <div class="dropdown profile-element">
                    <div class="logo">
                        <a href="{Koshkil::getLink('/admin')}">
                            <img alt="Imagen Perfil" class="img-circle img-responsive" src="{if $usuario->wlLogo}{$usuario->wlLogo->fullPath()}{else if $usuario->imagenPerfil}{$usuario->imagenPerfil->fullPath()}{else}{Koshkil::getPath('/img/defaults/profile-default.png')}{/if}" width="50" />
                        </a>
                    </div>
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="clear">
                            <span class="block m-t-xs">
                                <div class="">
                                    <strong class="font-bold">{$usuario->usr_nombre}</strong>
                                    <br />
                                    <small>Editar perfil <i class="fa fa-angle-down"></i></small>
                                </div>
                            </span>
                        </span>
                    </a>
                    <ul class="dropdown-menu animated fadeInRight m-t-xs">
                        <li><a href="{Koshkil::getLink('/admin/cuentas/perfil')}">Perfil</a></li>
                        <li class="divider"></li>
                        <li><a href="{Koshkil::getLink('/admin/logout')}">Cerrar Sesi&oacute;n</a></li>
                    </ul>
                </div>
                <div class="logo-element">CP</div>
            </li>
            {Configure::write("Permissions.IgnorePlugins", true)}
            {foreach $menu as $id => $option}
            {if isset($option["roles"]) && isset($option["rules"])}
            {rule_or_role roles="{$option["roles"]}" rules="{$option["rules"]}"}
            <li id="{$id}" {if (isset($option["status"]) && $option["status"]=="open") || (isset($option["active"]) && $option["active"]===true)} class="active" {/if}>
                <a href="{if isset($option["options"]) && is_array($option["options"])}#{else}{$option["link"]}{/if}">
                    {if $option["iconmenu"]}<i class="{$option["iconmenu"]} fa-fw"></i>{/if}
                    <span class="nav-label">{$option["text"]}</span>
                    {if isset($option["options"]) && is_array($option["options"])}<span class="fa arrow"></span>{/if}
                </a>
                {if isset($option["options"]) && is_array($option["options"])}
                <ul class="nav nav-second-level{if isset($option['is_plugin'])}-woptions{/if} collapse">
                    {foreach $option["options"] as $sid => $soption}
                    {if isset($soption["roles"]) && isset($soption["rules"])}
                    {rule_or_role roles="{$soption["roles"]}" rules="{$soption["rules"]}"}
                    {if isset($soption["options"]) && is_array($soption["options"])}
                    <li id="{$sid}" {if isset($soption["status"]) && $soption["status"]=="open"} class="active" {/if}>
                        <a href="#">
                            {if isset($soption["iconmenu"])}<i class="{$soption["iconmenu"]} fa-fw"></i>{/if}
                            <span class="nav-label">{$soption["text"]}</span>
                            <span class="fa arrow"></span>
                        </a>
                        <ul class="nav nav-third-level collapse">
                            {foreach $soption["options"] as $tid => $toption}
                            {if isset($toption["roles"]) && isset($toption["rules"])}
                            {rule_or_role roles="{$toption["roles"]}" rules="{$toption["rules"]}"}
                            <li id="{$tid}" {if isset($toption["active"]) && $toption["active"]} class="active" {/if}>
                                <a href="{$toption["link"]}">{if isset($toption["iconmenu"])}<i class="{$toption["iconmenu"]} fa-fw"></i>{/if}{$toption["text"]}</a>
                            </li>
                            {/rule_or_role}
                            {/if}
                            {/foreach}
                        </ul>
                    </li>
                    {else}
                    <li id="{$sid}" {if isset($soption["active"]) && $soption["active"]} class="active" {/if}>
                        <a href="{$soption["link"]}">
                            {if isset($soption["iconmenu"])}<i class="{$soption["iconmenu"]} fa-fw"></i>{/if}
                            {$soption["text"]}
                        </a>
                    </li>
                    {/if}
                    {/rule_or_role}
                    {/if}
                    {/foreach}
                </ul>
                {/if}
            </li>
            {/rule_or_role}
            {/if}
            {/foreach}
            {Configure::delete("Permissions.IgnorePlugins")}
        </ul>

    </div>
</nav>