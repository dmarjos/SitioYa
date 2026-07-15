{*
 * I18n System Test Template
 * 
 * This template tests all translation methods to verify the I18n system
 * is working correctly in Smarty templates.
 * 
 * To test: Access this template through a controller and verify all
 * strings are translated correctly.
 *}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>I18n Test Page</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h2 { color: #333; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        .test-section { margin: 20px 0; padding: 15px; background: #f5f5f5; border-left: 4px solid #007bff; }
        .result { padding: 10px; margin: 5px 0; background: white; border: 1px solid #ddd; }
        .label { font-weight: bold; color: #666; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>I18n System Test Page</h1>
    <p>Current Language: <strong>{I18n::getLanguage()}</strong></p>
    
    {* Test 1: Modifier |t *}
    <div class="test-section">
        <h2>Test 1: Modifier |t</h2>
        
        <div class="result">
            <span class="label">Simple translation:</span>
            {'common.save'|t}
        </div>
        
        <div class="result">
            <span class="label">With domain:</span>
            {'required_field'|t:'validation'}
        </div>
        
        <div class="result">
            <span class="label">Multiple keys:</span>
            {'common.save'|t} | {'common.cancel'|t} | {'common.delete'|t}
        </div>
    </div>
    
    {* Test 2: Function {t} *}
    <div class="test-section">
        <h2>Test 2: Function {t}</h2>
        
        <div class="result">
            <span class="label">Basic usage:</span>
            {t key='common.welcome'}
        </div>
        
        <div class="result">
            <span class="label">With domain:</span>
            {t key='not_found' domain='errors'}
        </div>
        
        <div class="result">
            <span class="label">With parameters:</span>
            {t key='messages.record_saved' type='Usuario' id='123'}
        </div>
        
        <div class="result">
            <span class="label">Nested auth keys:</span>
            {t key='auth.login_title'} | {t key='auth.username_or_email'}
        </div>
    </div>
    
    {* Test 3: Block {trans} *}
    <div class="test-section">
        <h2>Test 3: Block {trans}</h2>
        
        <div class="result">
            <span class="label">Basic usage:</span>
            {trans}common.loading{/trans}
        </div>
        
        <div class="result">
            <span class="label">With domain:</span>
            {trans domain='errors'}general{/trans}
        </div>
        
        <div class="result">
            <span class="label">With parameters:</span>
            {trans key='table.showing_entries' start='1' end='10' total='100'}
                table.showing_entries
            {/trans}
        </div>
        
        <div class="result">
            <span class="label">With fallback:</span>
            {trans key='nonexistent.key' fallback=true}
                This is the fallback text if translation not found.
            {/trans}
        </div>
    </div>
    
    {* Test 4: Real-world UI Elements *}
    <div class="test-section">
        <h2>Test 4: Real-world UI Elements</h2>
        
        <div class="result">
            <span class="label">Buttons:</span>
            <button>{'common.save'|t}</button>
            <button>{'common.cancel'|t}</button>
            <button>{'common.delete'|t}</button>
        </div>
        
        <div class="result">
            <span class="label">Form labels:</span>
            <label>{'common.username'|t}:</label>
            <input type="text" placeholder="{t key='auth.username_placeholder'}">
        </div>
        
        <div class="result">
            <span class="label">Table headers:</span>
            <table border="1">
                <thead>
                    <tr>
                        <th>{'common.name'|t}</th>
                        <th>{'common.email'|t}</th>
                        <th>{'common.status'|t}</th>
                        <th>{'common.actions'|t}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Doe</td>
                        <td>john@example.com</td>
                        <td>{'common.active'|t}</td>
                        <td>
                            {'common.edit'|t} | {'common.delete'|t}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="result">
            <span class="label">Navigation:</span>
            <nav>
                <a href="#">{t key='nav.dashboard'}</a> |
                <a href="#">{t key='nav.users'}</a> |
                <a href="#">{t key='nav.settings'}</a> |
                <a href="#">{t key='nav.logout'}</a>
            </nav>
        </div>
    </div>
    
    {* Test 5: All Languages *}
    <div class="test-section">
        <h2>Test 5: Language Availability</h2>
        <p>To test different languages, change the session language:</p>
        <ul>
            <li><a href="?language=es">Spanish (Español)</a></li>
            <li><a href="?language=en">English</a></li>
            <li><a href="?language=pt">Portuguese (Português)</a></li>
        </ul>
        
        <div class="result">
            <span class="label">Sample text in current language:</span>
            {t key='auth.login_title'} | 
            {t key='common.welcome'} | 
            {t key='messages.changes_saved'}
        </div>
    </div>
    
    {* Test 6: Validation Messages *}
    <div class="test-section">
        <h2>Test 6: Validation Messages</h2>
        
        <div class="result">
            {t key='required_field' domain='validation'}
        </div>
        <div class="result">
            {t key='invalid_email' domain='validation'}
        </div>
        <div class="result">
            {t key='min_length' domain='validation' min='8'}
        </div>
        <div class="result">
            {t key='between' domain='validation' min='18' max='99'}
        </div>
    </div>
    
    {* Test 7: API Messages *}
    <div class="test-section">
        <h2>Test 7: API Messages</h2>
        
        <div class="result">
            {t key='auth.authentication_failure' domain='api'}
        </div>
        <div class="result">
            {t key='torneos.type_required' domain='api'}
        </div>
        <div class="result">
            {t key='torneos.invalid_type' domain='api' types='SF, SM, DF, DM'}
        </div>
    </div>
    
    {* Test 8: Error Messages *}
    <div class="test-section">
        <h2>Test 8: Error Messages</h2>
        
        <div class="result error">
            {t key='not_found' domain='errors'}
        </div>
        <div class="result error">
            {t key='record_not_found' domain='errors' type='Usuario'}
        </div>
        <div class="result error">
            {t key='access_denied' domain='errors'}
        </div>
    </div>
    
    <hr>
    
    <h3 class="success">✓ If all tests above show translated text, the I18n system is working correctly!</h3>
    <p>If you see translation keys instead of text (e.g., "common.save" instead of "Guardar"), check:</p>
    <ul>
        <li>Translation JSON files exist in config/locales/{I18n::getLanguage()}/</li>
        <li>JSON files have valid syntax</li>
        <li>I18n system is initialized in Controller</li>
        <li>Smarty plugins are loaded from src/Smarty/plugins/</li>
    </ul>
</body>
</html>
