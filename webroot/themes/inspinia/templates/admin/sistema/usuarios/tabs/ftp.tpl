<div id="ftp" class="tab-pane">
	<div class="panel-body no-bb">
		<div class="form-group">
			<div class="col-sm-2 control-label"><strong>{t key='user.ftp_host'}:</strong></div>
			<div class="col-md-10"><input type="text" name="ftp_host" id="ftp_host" class="form-control" value="{Koshkil::old('ftp_host')}" /></div>
		</div>

		<div class="form-group">
			<div class="col-sm-2 control-label"><strong>{t key='user.ftp_user'}:</strong></div>
			<div class="col-md-10"><input type="text" name="ftp_user" id="ftp_user" class="form-control" value="{Koshkil::old('ftp_user')}"/></div>
		</div>

		<div class="form-group">
			<div class="col-sm-2 control-label"><strong>{t key='user.ftp_password'}:</strong></div>
			<div class="col-md-10"><input type="text" name="ftp_password" id="ftp_password" class="form-control" value="{Koshkil::old('ftp_password')}"/></div>
		</div>

		<div class="form-group">
			<div class="col-sm-2 control-label"><strong>{t key='user.ftp_folder'}:</strong></div>
			<div class="col-md-10"><input type="text" name="ftp_folder" id="ftp_folder" class="form-control" value="{Koshkil::old('ftp_folder')}"/></div>
		</div>

		<div class="form-group">
			<div class="col-sm-2 control-label"><strong>{t key='user.ftp_remote_url'}:</strong></div>
			<div class="col-md-10"><input type="text" name="ftp_url" id="ftp_url" class="form-control" value="{Koshkil::old('ftp_url')}" placeholder="Ej: http://www.dominio-cliente.com"/></div>
		</div>
	</div>
</div>
