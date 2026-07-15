<div class="form-group{if Koshkil::hasError('email')} has-error{/if}">
    <label class="col-sm-2 control-label">{t key='email'}<span class="pull-right oblig">(*)</span></label>
    <div class="col-sm-10"><input type="text" name="email" class="form-control" value="{Koshkil::old('email')}"></div>
</div>
<div class="form-group{if Koshkil::hasError('password')} has-error{/if}">
    <label class="col-sm-2 control-label">{t key='password'}<span class="pull-right oblig">(**)</span></label>
    <div class="col-sm-10"><input type="password" name="password" autocomplete="no" class="form-control" value="{Koshkil::old('password')}"></div>
</div>
<div class="form-group{if Koshkil::hasError('re_password')} has-error{/if}">
    <label class="col-sm-2 control-label">{t key='user.verify_password'}<span class="pull-right oblig">(**)</span></label>
    <div class="col-sm-10"><input type="password" name="re_password" autocomplete="no" class="form-control" value="{Koshkil::old('re_password')}"></div>
</div>
<div class="form-group{if Koshkil::hasError('nombre')} has-error{/if}">
    <label class="col-sm-2 control-label">{t key='name'}<span class="pull-right oblig">(*)</span></label>
    <div class="col-sm-10"><input type="text" name="nombre" class="form-control" value="{Koshkil::old('nombre')}"></div>
</div>
<div class="form-group{if Koshkil::hasError('apellido')} has-error{/if}">
    <label class="col-sm-2 control-label">{t key='lastname'}</label>
    <div class="col-sm-10"><input type="text" name="apellido" class="form-control" value="{Koshkil::old('apellido')}"></div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='user.profile_image'}:</label>
    <div class="col-sm-10" id="imagen-perfil"{if $record->imagenPerfil} data-src="{$record->imagenPerfil->fullPath}"{/if}></div>
</div>
