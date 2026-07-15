{include file="common/navigation.tpl"}

{if !$enabled}
<div class="row">
	<div class="col-lg-12">
		<div class="ibox float-e-margins">
			<div class="ibox-content">
				<div class="alert alert-warning">
					<i class="fa fa-exclamation-triangle"></i> {__d('admin', 'cache.disabled')}
				</div>
			</div>
		</div>
	</div>
</div>
{else}

<div class="row">
	<div class="col-lg-12">
		<div class="ibox float-e-margins">
			<div class="ibox-title">
				<h5><i class="fa fa-dashboard"></i> {__d('admin', 'cache.dashboard.title')}</h5>
				<div class="ibox-tools">
					<button type="button" class="btn btn-primary btn-xs" id="refresh-stats">
						<i class="fa fa-refresh"></i> {__d('admin', 'cache.actions.refresh_stats')}
					</button>
				</div>
			</div>
			<div class="ibox-content">
				<div class="row">
					<div class="col-lg-12">
						<p class="text-muted">
							<strong>{__('engine')|capitalize}:</strong> {$config.default|default:'file'} |
							<strong>{t key='admin.ttl_label'}</strong> {$config.globalTTL|default:3600}s
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="row">
	{foreach from=['i18n', 'models', 'plugins', 'query', 'session', 'api', 'default'] item=domain}
	{if isset($statistics[$domain])}
	<div class="col-lg-6">
		<div class="ibox float-e-margins">
			<div class="ibox-title">
				<h5>
					<i class="fa fa-database"></i> 
					{__d('admin', "cache.domains.$domain")|capitalize}
				</h5>
				<div class="ibox-tools">
					{if isset($statistics[$domain].enabled) && $statistics[$domain].enabled}
						<span class="label label-primary">{__d('admin', 'cache.dashboard.enabled')}</span>
					{else}
						<span class="label label-default">{__d('admin', 'cache.dashboard.disabled')}</span>
					{/if}
				</div>
			</div>
			<div class="ibox-content">
				{if isset($statistics[$domain].error)}
					<div class="alert alert-danger">
						<i class="fa fa-exclamation-circle"></i> {$statistics[$domain].error}
					</div>
				{else}
					<div class="row m-b-sm">
						<div class="col-sm-6">
							<small class="stats-label">{__d('admin', 'cache.dashboard.engine')}:</small>
							<h4>{$statistics[$domain].engine|default:'default'}</h4>
						</div>
						<div class="col-sm-6">
							<small class="stats-label">{t key='admin.ttl_label'}</small>
							<h4>{$statistics[$domain].ttl|default:0}s</h4>
						</div>
					</div>
					
					{if isset($statistics[$domain].stats)}
					<div class="row">
						<div class="col-sm-6">
							<div class="widget style1 navy-bg">
								<div class="row">
									<div class="col-xs-4">
										<i class="fa fa-check-circle fa-3x"></i>
									</div>
									<div class="col-xs-8 text-right">
										<span class="stats-label">{__d('admin', 'cache.stats.hits')}</span>
										<h3 class="font-bold">{$statistics[$domain].stats.hits|default:0}</h3>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="widget style1 red-bg">
								<div class="row">
									<div class="col-xs-4">
										<i class="fa fa-times-circle fa-3x"></i>
									</div>
									<div class="col-xs-8 text-right">
										<span class="stats-label">{__d('admin', 'cache.stats.misses')}</span>
										<h3 class="font-bold">{$statistics[$domain].stats.misses|default:0}</h3>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="row m-t-sm">
						<div class="col-sm-4">
							<small class="stats-label">{__d('admin', 'cache.stats.sets')}:</small>
							<h4>{$statistics[$domain].stats.sets|default:0}</h4>
						</div>
						<div class="col-sm-4">
							<small class="stats-label">{__d('admin', 'cache.stats.gets')}:</small>
							<h4>{$statistics[$domain].stats.gets|default:0}</h4>
						</div>
						<div class="col-sm-4">
							<small class="stats-label">{__d('admin', 'cache.stats.hit_rate')}:</small>
							<h4>{($statistics[$domain].stats.hit_rate * 100)|string_format:"%.1f"}%</h4>
						</div>
					</div>
					{/if}
					
					<div class="row m-t-md">
						<div class="col-sm-6">
							<button type="button" class="btn btn-warning btn-block btn-clear-domain" data-domain="{$domain}">
								<i class="fa fa-trash"></i> {__d('admin', 'cache.actions.clear_domain')}
							</button>
						</div>
						<div class="col-sm-6">
							<button type="button" class="btn btn-info btn-block btn-warm-domain" data-domain="{$domain}">
								<i class="fa fa-fire"></i> {__d('admin', 'cache.actions.warm')}
							</button>
						</div>
					</div>
				{/if}
			</div>
		</div>
	</div>
	{/if}
	{/foreach}
</div>

{if $redisInfo !== null}
<div class="row">
	<div class="col-lg-12">
		<div class="ibox float-e-margins">
			<div class="ibox-title">
				<h5><i class="fa fa-server"></i> {__d('admin', 'cache.redis.title')}</h5>
				<div class="ibox-tools">
					{if isset($redisInfo.connected) && $redisInfo.connected}
						<span class="label label-primary">{__d('admin', 'cache.redis.connected')}</span>
					{else}
						<span class="label label-danger">{__d('admin', 'cache.redis.disconnected')}</span>
					{/if}
				</div>
			</div>
			<div class="ibox-content">
				{if isset($redisInfo.error)}
					<div class="alert alert-danger">
						<i class="fa fa-exclamation-circle"></i> {$redisInfo.error}
					</div>
				{else}
					<div class="row">
						<div class="col-sm-3">
							<small class="stats-label">{__d('admin', 'cache.redis.host')}:</small>
							<h4>{$redisInfo.host|default:'N/A'}:{$redisInfo.port|default:6379}</h4>
						</div>
						<div class="col-sm-3">
							<small class="stats-label">{__d('admin', 'cache.redis.database')}:</small>
							<h4>{$redisInfo.database|default:0}</h4>
						</div>
						{if isset($redisInfo.memory)}
						<div class="col-sm-3">
							<small class="stats-label">{__d('admin', 'cache.redis.memory')}:</small>
							<h4>{$redisInfo.memory}</h4>
						</div>
						{/if}
						{if isset($redisInfo.clients)}
						<div class="col-sm-3">
							<small class="stats-label">{__d('admin', 'cache.redis.clients')}:</small>
							<h4>{$redisInfo.clients}</h4>
						</div>
						{/if}
					</div>
				{/if}
			</div>
		</div>
	</div>
</div>
{/if}

<div class="row">
	<div class="col-lg-12">
		<div class="ibox float-e-margins">
			<div class="ibox-content">
				<div class="row">
					<div class="col-sm-6">
						<button type="button" class="btn btn-danger btn-lg btn-block" id="clear-all-cache">
							<i class="fa fa-trash"></i> {__d('admin', 'cache.actions.clear_all')}
						</button>
					</div>
					<div class="col-sm-6">
						<button type="button" class="btn btn-primary btn-lg btn-block" id="warm-all-cache">
							<i class="fa fa-fire"></i> {__d('admin', 'cache.actions.warm_all')}
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

{/if}

<style>
.stats-label {
	color: #676a6c;
	text-transform: uppercase;
	font-weight: 600;
}
.widget.style1 {
	padding: 15px 20px;
}
.widget h3 {
	margin-top: 5px;
	margin-bottom: 0;
}
</style>
