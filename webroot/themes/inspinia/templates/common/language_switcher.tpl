{*
 * Language Switcher Component
 * Displays a dropdown menu with available languages
 * Uses flag emojis and language abbreviations (ES, EN, PT)
 *}
<li class="dropdown language-switcher">
    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
        <i class="fa fa-globe"></i>
        <span id="current-language-label">
            {if $smarty.session.Language.abbreviature == 'en'}
                🇬🇧 EN
            {elseif $smarty.session.Language.abbreviature == 'pt'}
                🇧🇷 PT
            {else}
                🇪🇸 ES
            {/if}
        </span>
        <b class="caret"></b>
    </a>
    <ul class="dropdown-menu dropdown-messages language-menu">
        <li class="dropdown-header language-header">
            {'common.select_language'|t}
        </li>
        <li class="divider"></li>
        
        <li>
            <a href="#" class="language-option" data-lang="es" title="Español">
                <span class="flag-icon">🇪🇸</span>
                <span class="lang-code">ES</span>
                <span class="lang-name">Español</span>
            </a>
        </li>
        
        <li>
            <a href="#" class="language-option" data-lang="en" title="English">
                <span class="flag-icon">🇬🇧</span>
                <span class="lang-code">EN</span>
                <span class="lang-name">English</span>
            </a>
        </li>
        
        <li>
            <a href="#" class="language-option" data-lang="pt" title="Português">
                <span class="flag-icon">🇧🇷</span>
                <span class="lang-code">PT</span>
                <span class="lang-name">Português</span>
            </a>
        </li>
    </ul>
</li>

<style>
.language-switcher {
    padding: 0 10px;
}

.language-switcher a.dropdown-toggle {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #333;
    text-decoration: none;
    font-weight: 500;
    padding: 10px 0;
}

.language-switcher a.dropdown-toggle:hover {
    color: #39b3d7;
}

#current-language-label {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 13px;
}

.language-menu {
    min-width: 180px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
}

.language-header {
    padding: 10px 15px;
    font-weight: 600;
    color: #333;
    font-size: 12px;
}

.language-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 15px !important;
    color: #333;
    text-decoration: none;
    transition: background-color 0.2s ease;
}

.language-option:hover {
    background-color: #f5f5f5;
    color: #39b3d7;
}

.language-option .flag-icon {
    font-size: 18px;
    min-width: 24px;
}

.language-option .lang-code {
    font-weight: 600;
    font-size: 12px;
    min-width: 30px;
}

.language-option .lang-name {
    font-size: 12px;
    flex: 1;
}

/* Active language indicator */
.language-option.active {
    background-color: #e8f4f8;
    border-left: 3px solid #39b3d7;
    padding-left: 12px !important;
}

.language-option.active .lang-code,
.language-option.active .lang-name {
    color: #39b3d7;
    font-weight: 600;
}

@media (max-width: 768px) {
    .language-switcher a.dropdown-toggle {
        padding: 5px 0;
    }
    
    #current-language-label {
        font-size: 11px;
    }
    
    .language-option {
        font-size: 12px;
        padding: 8px 10px !important;
    }
    
    .language-option .flag-icon {
        font-size: 16px;
    }
}
</style>

<script>
$(document).ready(function() {
    // Get current language from session
    var currentLang = '{$smarty.session.Language.abbreviature|default:"es"}';
    
    // Mark active language option
    $('.language-option[data-lang="' + currentLang + '"]').addClass('active');
    
    // Handle language selection
    $('.language-option').on('click', function(e) {
        e.preventDefault();
        
        var selectedLang = $(this).data('lang');
        
        // Show loading indicator
        var originalHtml = $(this).html();
        $(this).html('<i class="fa fa-spinner fa-spin"></i> Cambiando...');
        
        // Call API to change language
        $.ajax({
            url: '{Koshkil::getLink("/admin/ajax/language")}',
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'changeLanguage',
                language: selectedLang
            },
            success: function(response) {
                if (response.status === 'ok') {
                    // Update current language label
                    var flagMap = {
                        'es': '🇪🇸 ES',
                        'en': '🇬🇧 EN',
                        'pt': '🇧🇷 PT'
                    };
                    
                    $('#current-language-label').text(flagMap[selectedLang]);
                    
                    // Update active state
                    $('.language-option').removeClass('active');
                    $(this).closest('.language-option').addClass('active');
                    
                    // Close dropdown
                    $('.language-switcher').removeClass('open');
                    
                    // Show success message
                    toastr.success('Idioma cambiado correctamente');
                    
                    // Reload page after a short delay
                    setTimeout(function() {
                        location.reload();
                    }, 500);
                } else {
                    toastr.error('Error al cambiar el idioma');
                    $(this).html(originalHtml);
                }
            },
            error: function() {
                toastr.error('Error de conexión');
                $(this).html(originalHtml);
            }
        });
    });
});
</script>
