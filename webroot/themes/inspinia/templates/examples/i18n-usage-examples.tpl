{*
 * I18n Translation Usage Examples in Smarty Templates
 * 
 * This file demonstrates all the ways to use translation functions
 * in Smarty templates with the Koshkil I18n system.
 *}

{* =============================================== *}
{* METHOD 1: Modifier (|t) - Simple translations *}
{* =============================================== *}

{* Basic usage - translates from default domain (common) *}
<button>{'common.save'|t}</button>
<button>{'common.cancel'|t}</button>
<button>{'common.delete'|t}</button>

{* Specify domain as second parameter *}
<span class="error">{'required_field'|t:'validation'}</span>
<span class="error">{'invalid_email'|t:'validation'}</span>

{* With parameters (as JSON string - less common, prefer function syntax) *}
<p>{'user.greeting'|t:'common':'{\"name\":\"John\"}'}</p>


{* =============================================== *}
{* METHOD 2: Function {t} - Flexible with params *}
{* =============================================== *}

{* Basic usage *}
<h1>{t key='common.welcome'}</h1>
<p>{t key='errors.not_found'}</p>

{* With domain *}
<span class="error">{t key='required_field' domain='validation'}</span>

{* With parameters (recommended way) *}
<p>{t key='user.greeting' name='John' age=25}</p>
<p>{t key='errors.record_not_found' type='Usuario'}</p>

{* Using variable values *}
<p>{t key='user.greeting' name=$usuario->usr_nombre}</p>

{* Multiple parameters *}
{t key='api.torneos.invalid_type' domain='api' types='SF, SM, DF, DM'}

{* Assign to variable instead of outputting *}
{t key='common.save' assign='saveButtonText'}
<button>{$saveButtonText}</button>


{* =============================================== *}
{* METHOD 3: Block {trans} - Multi-line content  *}
{* =============================================== *}

{* Basic usage *}
{trans}common.welcome_message{/trans}

{* With domain *}
{trans domain='validation'}required_field{/trans}

{* With parameters *}
{trans domain='user' name='John' age=25}
    user.full_description
{/trans}

{* With fallback text (if translation not found) *}
{trans key='custom.message' fallback=true}
    This is the default message if translation key 'custom.message' is not found.
    It can span multiple lines.
{/trans}

{* With variable parameters *}
{trans key='user.greeting' name=$usuario->usr_nombre}
    user.greeting
{/trans}


{* =============================================== *}
{* REAL-WORLD EXAMPLES                            *}
{* =============================================== *}

{* Login Form *}
<form method="POST">
    <h2>{t key='auth.login_title' domain='common'}</h2>
    
    <div class="form-group">
        <label>{t key='auth.username_or_email'}</label>
        <input type="text" name="email" 
               placeholder="{t key='auth.username_placeholder'}" 
               required>
    </div>
    
    <div class="form-group">
        <label>{t key='auth.password'}</label>
        <input type="password" name="password" 
               placeholder="{t key='auth.password_placeholder'}" 
               required>
    </div>
    
    <button type="submit" class="btn btn-primary">
        {'auth.login_button'|t}
    </button>
    
    <a href="#">{t key='auth.forgot_password'}</a>
</form>

{* Modal Dialog *}
<div class="modal">
    <div class="modal-header">
        <h4>{t key='modal.reset_password_title'}</h4>
    </div>
    <div class="modal-body">
        <div class="form-group">
            <input type="email" 
                   placeholder="{t key='auth.email_placeholder'}">
        </div>
        <button class="btn btn-success">
            {'common.submit'|t}
        </button>
    </div>
</div>

{* Data Table *}
<table>
    <thead>
        <tr>
            <th>{'common.name'|t}</th>
            <th>{'common.email'|t}</th>
            <th>{'common.status'|t}</th>
            <th>{'common.actions'|t}</th>
        </tr>
    </thead>
    <tbody>
        {foreach $usuarios as $usuario}
        <tr>
            <td>{$usuario->usr_nombre}</td>
            <td>{$usuario->usr_email}</td>
            <td>
                {if $usuario->usr_activo}
                    {'common.active'|t}
                {else}
                    {'common.inactive'|t}
                {/if}
            </td>
            <td>
                <button>{'common.edit'|t}</button>
                <button>{'common.delete'|t}</button>
            </td>
        </tr>
        {/foreach}
    </tbody>
</table>

{* Error Messages *}
{if $errorMessage}
    <div class="alert alert-danger">
        {t key=$errorMessage domain='errors'}
    </div>
{/if}

{* Success Message with Parameters *}
{if $savedRecord}
    <div class="alert alert-success">
        {t key='messages.record_saved' type=$recordType id=$recordId}
    </div>
{/if}

{* Pluralization Example *}
<p>
    {if $count == 1}
        {'common.one_result'|t}
    {else}
        {t key='common.many_results' count=$count}
    {/if}
</p>

{* Navigation Menu *}
<nav>
    <a href="/admin">{'nav.dashboard'|t}</a>
    <a href="/admin/usuarios">{'nav.users'|t}</a>
    <a href="/admin/settings">{'nav.settings'|t}</a>
    <a href="/logout">{'nav.logout'|t}</a>
</nav>
