<!DOCTYPE html>
	<html lang="ko-KR">
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<title>로그인 &lsaquo; PARKKIM &#8212; 워드프레스</title>
	<meta name='robots' content='max-image-preview:large, noindex, noarchive' />
<link rel='stylesheet' id='dashicons-css' href='https://parkkim.net/wp-includes/css/dashicons.min.css?ver=7.2' media='all' />
<link rel='stylesheet' id='buttons-css' href='https://parkkim.net/wp-includes/css/buttons.min.css?ver=7.2' media='all' />
<link rel='stylesheet' id='forms-css' href='https://parkkim.net/wp-admin/css/forms.min.css?ver=7.2' media='all' />
<link rel='stylesheet' id='l10n-css' href='https://parkkim.net/wp-admin/css/l10n.min.css?ver=7.2' media='all' />
<link rel='stylesheet' id='wp-base-styles-css' href='https://parkkim.net/wp-includes/css/dist/base-styles/admin-schemes.min.css?ver=7.2' media='all' />
<link rel='stylesheet' id='wp-tooltip-css' href='https://parkkim.net/wp-admin/css/wp-tooltip.min.css?ver=7.2' media='all' />
<link rel='stylesheet' id='login-css' href='https://parkkim.net/wp-admin/css/login.min.css?ver=7.2' media='all' />
	<meta name='referrer' content='strict-origin-when-cross-origin' />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		</head>
	<body class="login no-js login-action-login wp-core-ui admin-color-modern locale-ko-kr">
	<script>
document.body.className = document.body.className.replace('no-js','js');
</script>

				<h1 class="screen-reader-text">로그인</h1>
			<div id="login">
		<h1 role="presentation" class="wp-login-logo"><a href="https://wordpress.org/">워드프레스 제공</a></h1>
	
		<form name="loginform" id="loginform" action="https://parkkim.net/wp-login.php" method="post">
			<p>
				<label for="user_login">사용자명 또는 이메일 주소</label>
				<input type="text" name="log" id="user_login" class="input ltr" value="" size="20" autocapitalize="off" autocomplete="username" required="required" />
			</p>

			<div class="user-pass-wrap">
				<label for="user_pass">비밀번호</label>
				<div class="wp-pwd">
					<input type="password" name="pwd" id="user_pass" class="input password-input ltr" value="" size="20" autocomplete="current-password" spellcheck="false" required="required" />
					<button type="button" class="button button-secondary wp-hide-pw hide-if-no-js" data-toggle="0" aria-label="비밀번호 표시">
						<span class="dashicons dashicons-visibility" aria-hidden="true"></span>
					</button>
				</div>
			</div>
									<p class="forgetmenot">
				<input name="rememberme" type="checkbox" id="rememberme" value="forever"  />
				<label for="rememberme">기억하기</label>
				<span class="wp-tooltip wp-is-toggletip">
				<button aria-haspopup="dialog" aria-label="도움말" class="wp-tooltip__toggle" popovertarget="rememberme-help-toggletip" type="button"><span aria-hidden="true" class="dashicons dashicons-editor-help"></span></button>
				<span popover="hint" id="rememberme-help-toggletip-hint" class="wp-tooltip__bubble wp-tooltip__hint" aria-hidden="true"><span class="wp-tooltip__text">도움말</span></span><span popover="auto" id="rememberme-help-toggletip" class="wp-tooltip__bubble" role="dialog" aria-label="도움말" tabindex="-1" autofocus><span id="rememberme-help-toggletip-text" class="wp-tooltip__text">&quot;로그인 상태 유지&quot;를 선택하면 이 기기에서 다시 로그인하라는 요청을 받기까지의 시간이 늘어납니다. 계정을 안전하게 보호하려면 개인 기기에서만 이 옵션을 사용하세요.</span><button type="button" class="wp-tooltip__close" popovertarget="rememberme-help-toggletip" popovertargetaction="hide" aria-label="닫기"><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button></span></span>			</p>
			<p class="submit">
				<input type="submit" name="wp-submit" id="wp-submit" class="button button-primary button-large" value="로그인" />
									<input type="hidden" name="redirect_to" value="https://parkkim.net/wp-admin/edit.php" />
									<input type="hidden" name="testcookie" value="1" />
			</p>
		</form>

					<p id="nav">
				<a class="wp-login-lost-password" href="https://parkkim.net/wp-login.php?action=lostpassword">비밀번호를 잊으셨나요?</a>			</p>
			<script>
function wp_attempt_focus() {setTimeout( function() {try {d = document.getElementById( "user_login" );d.focus(); d.select();} catch( er ) {}}, 200);}
wp_attempt_focus();
if ( typeof wpOnload === 'function' ) { wpOnload() }
</script>
		<p id="backtoblog">
			<a href="https://parkkim.net/">&larr; PARKKIM(으)로 가기</a>		</p>
			</div>
				<div class="language-switcher">
				<form id="language-switcher" method="get">

					<label for="language-switcher-locales">
						언어<span class="dashicons dashicons-translation" aria-hidden="true"></span>
					</label>

					<select name="wp_lang" id="language-switcher-locales"><option value="en_US" lang="en" data-installed="1">English (United States)</option>
<option value="ko_KR" lang="ko" selected='selected' data-installed="1">한국어</option></select>
											<input type="hidden" name="redirect_to" value="https://parkkim.net/wp-admin/edit.php" />
					
					
						<input type="submit" class="button" value="변경">

					</form>
				</div>
			
	<script id="clipboard-js" src="https://parkkim.net/wp-includes/js/clipboard.min.js?ver=2.0.11"></script>
<script id="jquery-core-js" src="https://parkkim.net/wp-includes/js/jquery/jquery.min.js?ver=3.7.1"></script>
<script id="jquery-migrate-js" src="https://parkkim.net/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.6.0"></script>
<script id="zxcvbn-async-js-extra">
var _zxcvbnSettings = {"src":"https://parkkim.net/wp-includes/js/zxcvbn.min.js"};
//# sourceURL=zxcvbn-async-js-extra
</script>
<script id="zxcvbn-async-js" src="https://parkkim.net/wp-includes/js/zxcvbn-async.min.js?ver=1.0"></script>
<script id="wp-hooks-js" src="https://parkkim.net/wp-includes/js/dist/hooks.min.js?ver=f0f188028580e8dc1255"></script>
<script id="wp-i18n-js" src="https://parkkim.net/wp-includes/js/dist/i18n.min.js?ver=1dfe7db3940c23ea9216"></script>
<script id="wp-i18n-js-after">
wp.i18n.setLocaleData( { 'text direction\u0004ltr': [ 'ltr' ] } );
//# sourceURL=wp-i18n-js-after
</script>
<script id="password-strength-meter-js-extra">
var pwsL10n = {"unknown":"\ube44\ubc00\ubc88\ud638 \uac15\ub3c4 \uc54c \uc218 \uc5c6\uc74c","short":"\ub9e4\uc6b0 \uc57d\ud568","bad":"\uc57d\ud568","good":"\ubcf4\ud1b5","strong":"\uac15\ud568","mismatch":"\ubd88\uc77c\uce58"};
//# sourceURL=password-strength-meter-js-extra
</script>
<script id="password-strength-meter-js-translations">
( function( domain, translations ) {
	var localeData = translations.locale_data[ domain ] || translations.locale_data.messages;
	localeData[""].domain = domain;
	wp.i18n.setLocaleData( localeData, domain );
} )( "default", {"translation-revision-date":"2026-12-17 09:26:11+0000","generator":"GlotPress\/4.1.0","domain":"messages","locale_data":{"messages":{"":{"domain":"messages","plural-forms":"nplurals=1; plural=0;","lang":"ko_KR"},"%1$s is deprecated since version %2$s! Use %3$s instead. Please consider writing more inclusive code.":["%2$s\ubc84\uc804\ubd80\ud130 %1$s\uc744(\ub97c) \uc0ac\uc6a9\ud558\uc9c0 \uc54a\uc2b5\ub2c8\ub2e4! \ub300\uc2e0 %3$s\uc744(\ub97c) \uc0ac\uc6a9\ud558\uc138\uc694. \ub354 \ud3ec\uad04\uc801\uc778 \ucf54\ub4dc \uc4f0\uae30\ub97c \uace0\ub824\ud574\uc8fc\uc138\uc694."]}},"comment":{"reference":"wp-admin\/js\/password-strength-meter.js"}} );
//# sourceURL=password-strength-meter-js-translations
</script>
<script id="password-strength-meter-js" src="https://parkkim.net/wp-admin/js/password-strength-meter.min.js?ver=7.2"></script>
<script id="underscore-js" src="https://parkkim.net/wp-includes/js/underscore.min.js?ver=1.13.8"></script>
<script id="wp-util-js-extra">
var _wpUtilSettings = {"ajax":{"url":"/wp-admin/admin-ajax.php"}};
//# sourceURL=wp-util-js-extra
</script>
<script id="wp-util-js" src="https://parkkim.net/wp-includes/js/wp-util.min.js?ver=7.2"></script>
<script id="wp-dom-ready-js" src="https://parkkim.net/wp-includes/js/dist/dom-ready.min.js?ver=3fe927cab37bf38d6a23"></script>
<script id="wp-a11y-js-translations">
( function( domain, translations ) {
	var localeData = translations.locale_data[ domain ] || translations.locale_data.messages;
	localeData[""].domain = domain;
	wp.i18n.setLocaleData( localeData, domain );
} )( "default", {"translation-revision-date":"2026-12-17 09:22:16+0000","generator":"GlotPress\/4.1.0","domain":"messages","locale_data":{"messages":{"":{"domain":"messages","plural-forms":"nplurals=1; plural=0;","lang":"ko_KR"},"Notifications":["\uc54c\ub9bc"]}},"comment":{"reference":"wp-includes\/js\/dist\/a11y.js"}} );
//# sourceURL=wp-a11y-js-translations
</script>
<script id="wp-a11y-js" src="https://parkkim.net/wp-includes/js/dist/a11y.min.js?ver=31c6cec5a4ff7aff483d"></script>
<script id="user-profile-js-extra">
var userProfileL10n = {"user_id":"0","nonce":"eba38cc69a"};
//# sourceURL=user-profile-js-extra
</script>
<script id="user-profile-js-translations">
( function( domain, translations ) {
	var localeData = translations.locale_data[ domain ] || translations.locale_data.messages;
	localeData[""].domain = domain;
	wp.i18n.setLocaleData( localeData, domain );
} )( "default", {"translation-revision-date":"2026-12-17 09:26:11+0000","generator":"GlotPress\/4.1.0","domain":"messages","locale_data":{"messages":{"":{"domain":"messages","plural-forms":"nplurals=1; plural=0;","lang":"ko_KR"},"Caps lock is on.":["Caps lock\uc774 \ucf1c\uc838 \uc788\uc2b5\ub2c8\ub2e4."],"Application password has been copied to your clipboard.":["\uc560\ud50c\ub9ac\ucf00\uc774\uc158 \ube44\ubc00\ubc88\ud638\uac00 \ud074\ub9bd\ubcf4\ub4dc\uc5d0 \ubcf5\uc0ac\ub418\uc5c8\uc2b5\ub2c8\ub2e4."],"Your new password has not been saved.":["\uc0c8 \ube44\ubc00\ubc88\ud638\uac00 \uc800\uc7a5\ub418\uc9c0 \uc54a\uc558\uc2b5\ub2c8\ub2e4."],"Confirm use of weak password":["\uc57d\ud55c \ube44\ubc00\ubc88\ud638 \uc0ac\uc6a9 \ud655\uc778"],"Hide password":["\ube44\ubc00\ubc88\ud638 \uc228\uae30\uae30"],"Show password":["\ube44\ubc00\ubc88\ud638 \ud45c\uc2dc"],"Hide":["\uc228\uae30\uae30"],"Show":["\ud45c\uc2dc"],"The changes you made will be lost if you navigate away from this page.":["\uc774 \ud398\uc774\uc9c0\uc5d0\uc11c \ub2e4\ub978 \uacf3\uc73c\ub85c \uc774\ub3d9\ud558\uba74 \ubcc0\uacbd \uc0ac\ud56d\uc774 \uc190\uc2e4\ub429\ub2c8\ub2e4."]}},"comment":{"reference":"wp-admin\/js\/user-profile.js"}} );
//# sourceURL=user-profile-js-translations
</script>
<script id="user-profile-js" src="https://parkkim.net/wp-admin/js/user-profile.min.js?ver=7.2"></script>
<script id="wp-tooltip-js" src="https://parkkim.net/wp-includes/js/wp-tooltip.js?ver=7.2"></script>
<link rel='prefetch' href='https://parkkim.net/wp-includes/js/utils.min.js?ver=7.2' as='script' />
<link rel='prefetch' href='https://parkkim.net/wp-includes/css/admin-bar.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-includes/css/wp-auth-check.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-includes/css/dist/commands/style.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/common.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/admin-menu.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/dashboard.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/list-tables.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/edit.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/revisions.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/media.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/themes.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/about.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/nav-menus.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/widgets.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-admin/css/site-icon.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-includes/css/dist/components/style.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-includes/css/wp-pointer.min.css?ver=7.2' as='style' />
<link rel='prefetch' href='https://parkkim.net/wp-includes/css/dist/theme/design-tokens.min.css?ver=7.2' as='style' />
<script>
( /**
 * Prefetches the page's rel=prefetch links with fetch() in browsers that do not support rel=prefetch.
 *
 * @link https://caniuse.com/link-rel-prefetch
 */
() => {
	if ( document.createElement( 'link' ).relList?.supports?.( 'prefetch' ) ) {
		return;
	}

	const prefetch = () => {
		for ( const link of /** @type {NodeListOf<HTMLLinkElement>} */ ( document.querySelectorAll( 'link[rel~="prefetch"][href]' ) ) ) {
			fetch( link.href, { mode: 'no-cors', credentials: 'include', priority: 'low' } )
				.then( ( response ) => response.blob() )
				.catch( () => {} );
		}
	};

	const schedule = () => {
		if ( 'requestIdleCallback' in window ) {
			window.requestIdleCallback( prefetch );
		} else {
			setTimeout( prefetch, 0 );
		}
	};

	if ( 'complete' === document.readyState ) {
		schedule();
	} else {
		window.addEventListener( 'load', schedule, { once: true } );
	}
} )();
//# sourceURL=wp_prefetch_admin_assets
</script>
	</body>
	</html>
	