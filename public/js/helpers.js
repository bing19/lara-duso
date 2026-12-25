!function(t,e){"use strict";function r(r,a,i,u,l){function f(){L=t.devicePixelRatio>1,i=c(i),a.delay>=0&&setTimeout(function(){s(!0)},a.delay),(a.delay<0||a.combined)&&(u.e=v(a.throttle,function(t){"resize"===t.type&&(w=B=-1),s(t.all)}),u.a=function(t){t=c(t),i.push.apply(i,t)},u.g=function(){return i=n(i).filter(function(){return!n(this).data(a.loadedName)})},u.f=function(t){for(var e=0;e<t.length;e++){var r=i.filter(function(){return this===t[e]});r.length&&s(!1,r)}},s(),n(a.appendScroll).on("scroll."+l+" resize."+l,u.e))}function c(t){var i=a.defaultImage,o=a.placeholder,u=a.imageBase,l=a.srcsetAttribute,f=a.loaderAttribute,c=a._f||{};t=n(t).filter(function(){var t=n(this),r=m(this);return!t.data(a.handledName)&&(t.attr(a.attribute)||t.attr(l)||t.attr(f)||c[r]!==e)}).data("plugin_"+a.name,r);for(var s=0,d=t.length;s<d;s++){var A=n(t[s]),g=m(t[s]),h=A.attr(a.imageBaseAttribute)||u;g===N&&h&&A.attr(l)&&A.attr(l,b(A.attr(l),h)),c[g]===e||A.attr(f)||A.attr(f,c[g]),g===N&&i&&!A.attr(E)?A.attr(E,i):g===N||!o||A.css(O)&&"none"!==A.css(O)||A.css(O,"url('"+o+"')")}return t}function s(t,e){if(!i.length)return void(a.autoDestroy&&r.destroy());for(var o=e||i,u=!1,l=a.imageBase||"",f=a.srcsetAttribute,c=a.handledName,s=0;s<o.length;s++)if(t||e||A(o[s])){var g=n(o[s]),h=m(o[s]),b=g.attr(a.attribute),v=g.attr(a.imageBaseAttribute)||l,p=g.attr(a.loaderAttribute);g.data(c)||a.visibleOnly&&!g.is(":visible")||!((b||g.attr(f))&&(h===N&&(v+b!==g.attr(E)||g.attr(f)!==g.attr(F))||h!==N&&v+b!==g.css(O))||p)||(u=!0,g.data(c,!0),d(g,h,v,p))}u&&(i=n(i).filter(function(){return!n(this).data(c)}))}function d(t,e,r,i){++z;var o=function(){y("onError",t),p(),o=n.noop};y("beforeLoad",t);var u=a.attribute,l=a.srcsetAttribute,f=a.sizesAttribute,c=a.retinaAttribute,s=a.removeAttribute,d=a.loadedName,A=t.attr(c);if(i){var g=function(){s&&t.removeAttr(a.loaderAttribute),t.data(d,!0),y(T,t),setTimeout(p,1),g=n.noop};t.off(I).one(I,o).one(D,g),y(i,t,function(e){e?(t.off(D),g()):(t.off(I),o())})||t.trigger(I)}else{var h=n(new Image);h.one(I,o).one(D,function(){t.hide(),e===N?t.attr(C,h.attr(C)).attr(F,h.attr(F)).attr(E,h.attr(E)):t.css(O,"url('"+h.attr(E)+"')"),t[a.effect](a.effectTime),s&&(t.removeAttr(u+" "+l+" "+c+" "+a.imageBaseAttribute),f!==C&&t.removeAttr(f)),t.data(d,!0),y(T,t),h.remove(),p()});var m=(L&&A?A:t.attr(u))||"";h.attr(C,t.attr(f)).attr(F,t.attr(l)).attr(E,m?r+m:null),h.complete&&h.trigger(D)}}function A(t){var e=t.getBoundingClientRect(),r=a.scrollDirection,n=a.threshold,i=h()+n>e.top&&-n<e.bottom,o=g()+n>e.left&&-n<e.right;return"vertical"===r?i:"horizontal"===r?o:i&&o}function g(){return w>=0?w:w=n(t).width()}function h(){return B>=0?B:B=n(t).height()}function m(t){return t.tagName.toLowerCase()}function b(t,e){if(e){var r=t.split(",");t="";for(var a=0,n=r.length;a<n;a++)t+=e+r[a].trim()+(a!==n-1?",":"")}return t}function v(t,e){var n,i=0;return function(o,u){function l(){i=+new Date,e.call(r,o)}var f=+new Date-i;n&&clearTimeout(n),f>t||!a.enableThrottle||u?l():n=setTimeout(l,t-f)}}function p(){--z,i.length||z||y("onFinishedAll")}function y(t,e,n){return!!(t=a[t])&&(t.apply(r,[].slice.call(arguments,1)),!0)}var z=0,w=-1,B=-1,L=!1,T="afterLoad",D="load",I="error",N="img",E="src",F="srcset",C="sizes",O="background-image";"event"===a.bind||o?f():n(t).on(D+"."+l,f)}function a(a,o){var u=this,l=n.extend({},u.config,o),f={},c=l.name+"-"+ ++i;return u.config=function(t,r){return r===e?l[t]:(l[t]=r,u)},u.addItems=function(t){return f.a&&f.a("string"===n.type(t)?n(t):t),u},u.getItems=function(){return f.g?f.g():{}},u.update=function(t){return f.e&&f.e({},!t),u},u.force=function(t){return f.f&&f.f("string"===n.type(t)?n(t):t),u},u.loadAll=function(){return f.e&&f.e({all:!0},!0),u},u.destroy=function(){return n(l.appendScroll).off("."+c,f.e),n(t).off("."+c),f={},e},r(u,l,a,f,c),l.chainable?a:u}var n=t.jQuery||t.Zepto,i=0,o=!1;n.fn.Lazy=n.fn.lazy=function(t){return new a(this,t)},n.Lazy=n.lazy=function(t,r,i){if(n.isFunction(r)&&(i=r,r=[]),n.isFunction(i)){t=n.isArray(t)?t:[t],r=n.isArray(r)?r:[r];for(var o=a.prototype.config,u=o._f||(o._f={}),l=0,f=t.length;l<f;l++)(o[t[l]]===e||n.isFunction(o[t[l]]))&&(o[t[l]]=i);for(var c=0,s=r.length;c<s;c++)u[r[c]]=t[0]}},a.prototype.config={name:"lazy",chainable:!0,autoDestroy:!0,bind:"load",threshold:500,visibleOnly:!1,appendScroll:t,scrollDirection:"both",imageBase:null,defaultImage:"data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==",placeholder:null,delay:-1,combined:!1,attribute:"data-src",srcsetAttribute:"data-srcset",sizesAttribute:"data-sizes",retinaAttribute:"data-retina",loaderAttribute:"data-loader",imageBaseAttribute:"data-imagebase",removeAttribute:!0,handledName:"handled",loadedName:"loaded",effect:"show",effectTime:0,enableThrottle:!0,throttle:250,beforeLoad:e,afterLoad:e,onError:e,onFinishedAll:e},n(t).on("load",function(){o=!0})}(window);
!function(e){var n;if("function"==typeof define&&define.amd&&(define(e),n=!0),"object"==typeof exports&&(module.exports=e(),n=!0),!n){var t=window.Cookies,o=window.Cookies=e();o.noConflict=function(){return window.Cookies=t,o}}}(function(){function e(){for(var e=0,n={};e<arguments.length;e++){var t=arguments[e];for(var o in t)n[o]=t[o]}return n}function n(e){return e.replace(/(%[0-9A-Z]{2})+/g,decodeURIComponent)}return function t(o){function r(){}function i(n,t,i){if("undefined"!=typeof document){"number"==typeof(i=e({path:"/"},r.defaults,i)).expires&&(i.expires=new Date(1*new Date+864e5*i.expires)),i.expires=i.expires?i.expires.toUTCString():"";try{var c=JSON.stringify(t);/^[\{\[]/.test(c)&&(t=c)}catch(e){}t=o.write?o.write(t,n):encodeURIComponent(String(t)).replace(/%(23|24|26|2B|3A|3C|3E|3D|2F|3F|40|5B|5D|5E|60|7B|7D|7C)/g,decodeURIComponent),n=encodeURIComponent(String(n)).replace(/%(23|24|26|2B|5E|60|7C)/g,decodeURIComponent).replace(/[\(\)]/g,escape);var f="";for(var u in i)i[u]&&(f+="; "+u,!0!==i[u]&&(f+="="+i[u].split(";")[0]));return document.cookie=n+"="+t+f}}function c(e,t){if("undefined"!=typeof document){for(var r={},i=document.cookie?document.cookie.split("; "):[],c=0;c<i.length;c++){var f=i[c].split("="),u=f.slice(1).join("=");t||'"'!==u.charAt(0)||(u=u.slice(1,-1));try{var a=n(f[0]);if(u=(o.read||o)(u,a)||n(u),t)try{u=JSON.parse(u)}catch(e){}if(r[a]=u,e===a)break}catch(e){}}return e?r[e]:r}}return r.set=i,r.get=function(e){return c(e,!1)},r.getJSON=function(e){return c(e,!0)},r.remove=function(n,t){i(n,"",e(t,{expires:-1}))},r.defaults={},r.withConverter=t,r}(function(){})});

$('.country-select').click(function(){
	$('.countries-container').toggleClass("show-slow");
})

$('.close-country').click(function(){
	$('.countries-container').toggleClass("show-slow");
})

$('.brands-checkbox-togler').click(function(){
	$('.brands-checkbox-togler').toggle();
});

$('.brands-checkbox-check').click(function(){
	$.each($(`.toggle-fliter-brands > label > span > span > input`), function(){
		$(this).attr('checked', 'checked')
	});
});

$('.brands-checkbox-hide').click(function(){
	$.each($(`.toggle-fliter-brands > label > span > span > input`), function(){
		$(this).removeAttr('checked');
	});
});

$('.toggler-fliter-brands').click(function(){
	let countel = $('.toggle-fliter-brands').data('count');
	let showtext = $('.toggler-fliter-brands').data('show-text');
	let hidetext = $('.toggler-fliter-brands').data('hide-text');
	$(`.toggle-fliter-brands > label:gt(-${countel-2})`).toggle();
	if ($('.toggler-fliter-brands').text() == showtext) {
		$('.toggler-fliter-brands').html(hidetext);
	}else{
		$('.toggler-fliter-brands').html(showtext);
	}
})

$('.departments__links').hover(function(){
	$('.header-overlay').css('display', 'block').css('visibility', 'visible').css('opacity', '1');
	$('.hover-overlay').css('display', 'block').css('visibility', 'visible').css('opacity', '1');
},function(){
	$('.header-overlay').css('display', 'none').css('visibility', 'hidden').css('opacity', '0');
	$('.hover-overlay').css('display', 'none').css('visibility', 'hidden').css('opacity', '0');
})

function setUrlParams(r, c){
	let url = new URL(window.location.href);
	if (r == 'results') {
		if (url.searchParams.get(r)) {
			url.searchParams.delete(r);
			url.searchParams.delete('page');
			url.searchParams.append(r, c.value);
		}else{
			url.searchParams.append(r, c.value);
		}
	}
	if (r == 'sort') {
		if (url.searchParams.get(r)) {
			url.searchParams.delete(r);
			url.searchParams.append(r, c.value);
		}else{
			url.searchParams.append(r, c.value);
		}
	}
	window.location.href = url;
}

$('#product-slideshow_gallery').desoSlide({
	thumbs: $('#product-slideshow_thumbs li > a'),
	effect: {
		provider: 'animate',
		name: 'sideFade'
	},
	overlay: 'none'
});

$('#product-slideshow_thumbs > li').click(function () {
	$("#product-slideshow_thumbs").parent().find('li').removeClass("active");
	$(this).addClass('active');
})

$('#product-slideshow_thumbs > li:nth-child(1)').addClass('active');

$("[data-toggle=popover]").popover({
	html : true,
	// trigger: 'focus',
	content: function() {
		var content = $(this).attr("data-popover-content");
		return $(content).children(".popover-body").html();
	}
});

$('.js-city').click(function(){
	let city_id = $(this).data('city');
	if ($(this).hasClass('main_other')) {
		$('#city-current').html($(this).find('span').text());
	}else{
		$('#city-current').html($(this).text());
	}
	Cookies.set('city', $(this).data('city'));
	$('.countries-container').toggleClass("show-slow");
	$('.countries-listing').find("._active").removeClass('_active');
	$(this).addClass('_active');
});

jQuery(document).ready(function(){
	if (typeof Cookies.get('cart') == 'undefined') {
		Cookies.set('cart', $('#token').attr('content'));
	}
	$('.cart-fast-preview').addClass('product-card__quickview--preload');
	$.post("/" + $('#token').attr('locale') + "/cart-update/" + Cookies.get('cart'), 
		{_token: $('#token').attr('content')}, 
		function(data) {
			$('.cart-fast-preview > a > span > .indicator__value').html(data.length);
			$('.cart-fast-preview .indicator__value2').html(data.length);
			$('.cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list').html('');
			let price = 0;
			$.each(data, function(index) {
				price = price + parseInt(data[index].price);
				$('.cart-amount').html(price);
				$('.cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list').append(`<div class="dropcart__product"><div class="dropcart__product-image"><a href="/${$('#token').attr('locale')}/product/${data[index].link}"><img src="${data[index].avatar_cube}" alt="${data[index].title}"></a></div><div class="dropcart__product-info"><div class="dropcart__product-name"><a href="/${$('#token').attr('locale')}/product/${data[index].link}">${data[index].title}</a></div><ul class="dropcart__product-options"><li></li></ul><div class="dropcart__product-meta"><span class="dropcart__product-quantity">${data[index].quantity}</span> x <span class="dropcart__product-price">${data[index].price}</span></div></div><button type="button" onclick="rCartzVLXkWJjr2D5AEda('${data[index].link}', this);$(this).addClass('product-card__quickview--preload')" class="dropcart__product-remove btn btn-light btn-sm btn-svg-icon"><svg width="10px" height="10px"><use xlink:href="/images/sprite.svg#cross-10"></use></svg></button></div>`);
			});
			$('.cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list').removeClass('product-card__quickview--preload');
			$('.cart-fast-preview').removeClass('product-card__quickview--preload');
			rCartzVLXkWJjr2D5AEda25D(parseInt(data.length));
		}
	);

	$.post("/" + $('#token').attr('locale') + "/wishlist/" + Cookies.get('cart'), 
		{_token: $('#token').attr('content')}, 
		function(data) {
			$('.my-wishes').html(data);
		}
	);

	$.post("/" + $('#token').attr('locale') + "/check-wishes/" + Cookies.get('cart'), 
		{_token: $('#token').attr('content')}, 
		function(data) {
			$.each(data, function(index) {
				$(`a[data-wish="${data[index].link}"]`).each(function(index) {
					$(this).addClass('wished');
					$(this).removeClass('animated');
					$(this).removeClass('tada');
				});
			});
		}
	);

	$.post("/" + $('#token').attr('locale') + "/check-compare/" + Cookies.get('cart'), 
		{_token: $('#token').attr('content')}, 
		function(data) {
			$.each(data, function(index) {
				$(`a[data-compare="${data[index].link}"]`).each(function(index) {
					let ico = $(this).find('i');
					ico.removeClass($(this).data('notinalist'));
					ico.addClass($(this).data('inalist'));
				});
			});
		}
	);	
});

function initLazyImages(scope) {
	var images = scope ? $(scope).find('.lazy') : $('.lazy');

	if (!images.length || typeof images.Lazy !== 'function') {
		return;
	}

	images.Lazy({
		scrollDirection: 'vertical',
		effect: 'fadeIn',
		effectTime: 450,
		threshold: 0
	});
}

$(function() {
	initLazyImages();
});

$(".heart").on('click touchstart', function(){
  $(this).toggleClass('is_animating');
});

$(".heart").on('animationend', function(){
  $(this).toggleClass('is_animating');
});

function rCartzVLXkWJjr2D5AEda(prod, el){
	$.post("/" + $('#token').attr('locale') + "/cart-remove/" + Cookies.get('cart'), {_token: $('#token').attr('content'), p: prod},
		function(d){
			if (d == 'removed') {
				$(el).parent().remove();
				let new_length = $('.cart-fast-preview > a > span > .indicator__value').text();
				$('.cart-fast-preview > a > span > .indicator__value').html(parseInt(new_length)-1);
				$('.cart-fast-preview .indicator__value2').html(parseInt(new_length)-1);
				rCartzVLXkWJjr2D5AEda25D(parseInt(new_length)-1);
			}
		}
	);
}

function rCartzVLXkWJjr1D5AEda(prod, el){
	$('.cart-modal-overlayed').fadeIn('fast');
	$.post("/" + $('#token').attr('locale') + "/cart-remove/" + Cookies.get('cart'), {_token: $('#token').attr('content'), p: prod},
		function(d){
			if (d == 'removed') {
				updateCartModal();
				updateCartPage();

			}
			$.post("/" + $('#token').attr('locale') + "/cart-update/" + Cookies.get('cart'), 
				{_token: $('#token').attr('content')}, 
				function(data) {
					$('.cart-fast-preview > a > span > .indicator__value').html(data.length);
					$('.cart-fast-preview .indicator__value2').html(data.length);
					$('.cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list').html('');
					let price = 0;
					$.each(data, function(index) {
						price = price + parseInt(data[index].price);
						$('.cart-amount').html(price);
						$('.cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list').append(`<div class="dropcart__product"><div class="dropcart__product-image"><a href="/${$('#token').attr('locale')}/product/${data[index].link}"><img src="${data[index].avatar_cube}" alt="${data[index].title}"></a></div><div class="dropcart__product-info"><div class="dropcart__product-name"><a href="/${$('#token').attr('locale')}/product/${data[index].link}">${data[index].title}</a></div><ul class="dropcart__product-options"><li></li></ul><div class="dropcart__product-meta"><span class="dropcart__product-quantity">${data[index].quantity}</span> x <span class="dropcart__product-price">${data[index].price}</span></div></div><button type="button" onclick="rCartzVLXkWJjr2D5AEda('${data[index].link}', this);$(this).addClass('product-card__quickview--preload')" class="dropcart__product-remove btn btn-light btn-sm btn-svg-icon"><svg width="10px" height="10px"><use xlink:href="/images/sprite.svg#cross-10"></use></svg></button></div>`);
					});
					$('.cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list').removeClass('product-card__quickview--preload');
					$('.cart-fast-preview').removeClass('product-card__quickview--preload');
					rCartzVLXkWJjr2D5AEda25D(parseInt(data.length));
					if (parseInt(data.length) < 1) {
						$('#quickview-modal > div > div > div > div > div > div.cart__actions > div > a.btn.btn-primary.cart__update-button').attr('href', 'javascript:;');
					}else{
						$('#quickview-modal > div > div > div > div > div > div.cart__actions > div > a.btn.btn-primary.cart__update-button').attr('href', "/" + $('#token').attr('locale') + "/cart");
					}
				}
			);
		}
	);
}

function rCartzVLXkWJjr1D4AEda1(prod, el, qu){
	$('.cart-modal-overlayed').fadeIn('fast');
	let va = $(el).attr('value'); 
	let quantity_new;
	if (qu == 'p') {
		quantity_new = parseInt(va)+1;
	}
	if (qu == 'm') {
		quantity_new = parseInt(va)-1;
	}
	$(el).attr('value', quantity_new); 

	$.post("/" + $('#token').attr('locale') + "/cart-quantity/" + Cookies.get('cart'), {_token: $('#token').attr('content'), p: prod, q: quantity_new},
		function(d){
			updateCartModal();
			updateCartPage();
			$.post("/" + $('#token').attr('locale') + "/cart-update/" + Cookies.get('cart'), 
				{_token: $('#token').attr('content')}, 
				function(data) {
					$('.cart-fast-preview > a > span > .indicator__value').html(data.length);
					$('.cart-fast-preview .indicator__value2').html(data.length);
					$('.cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list').html('');
					let price = 0;
					$.each(data, function(index) {
						price = price + parseInt(data[index].price);
						$('.cart-amount').html(price);
						$('.cart-amount').append(' ' + $('#token').attr('currency'));
						$('.cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list').append(`<div class="dropcart__product"><div class="dropcart__product-image"><a href="${$('#token').attr('locale')}/product/${data[index].link}"><img src="${data[index].avatar_cube}" alt="${data[index].title}"></a></div><div class="dropcart__product-info"><div class="dropcart__product-name"><a href="${$('#token').attr('locale')}/product/${data[index].link}">${data[index].title}</a></div><ul class="dropcart__product-options"><li></li></ul><div class="dropcart__product-meta"><span class="dropcart__product-quantity">${data[index].quantity}</span> x <span class="dropcart__product-price">${data[index].price}</span></div></div><button type="button" onclick="rCartzVLXkWJjr2D5AEda('${data[index].link}', this);$(this).addClass('product-card__quickview--preload')" class="dropcart__product-remove btn btn-light btn-sm btn-svg-icon"><svg width="10px" height="10px"><use xlink:href="/images/sprite.svg#cross-10"></use></svg></button></div>`);
					});
					$('.cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list').removeClass('product-card__quickview--preload');
					$('.cart-fast-preview').removeClass('product-card__quickview--preload');
					rCartzVLXkWJjr2D5AEda25D(parseInt(data.length));
					if (parseInt(data.length) < 1) {
						$('#quickview-modal > div > div > div > div > div > div.cart__actions > div > a.btn.btn-primary.cart__update-button').attr('href', 'javascript:;');
					}else{
						$('#quickview-modal > div > div > div > div > div > div.cart__actions > div > a.btn.btn-primary.cart__update-button').attr('href', "/" + $('#token').attr('locale') + "/cart");
					}
				}
			);
		}
	);
}

function updateCartModal(){
	$.post("/" + $('#token').attr('locale') + "/cart-modal-update/" + Cookies.get('cart'), 
		{_token: $('#token').attr('content')}, 
		function(data) {
			$('#cart-modal-upd').html(data);
			$('.cart-modal-overlayed').fadeOut('fast');
		}
	);
}

function updateCartPage(){
	$.post("/" + $('#token').attr('locale') + "/cart-page-update/" + Cookies.get('cart'), 
		{_token: $('#token').attr('content')}, 
		function(data) {
			$('#cart-page-upd').html(data);
		}
	);
}

function rCartzVLXkWJjr2D5AEda25D(el){
	if (el < 1) {
		$('.show-empty-cart').each(function(){
			$(this).fadeIn('fast');
		})
	}else{
		$('.show-empty-cart').each(function(){
			$(this).hide();
		})
	}
}

function rWishzVLXkWJjr12D5AEda5D(prod, el){
	if ($(el).hasClass('wished')) {
		$(el).css('opacity', 0.7);
		$(el).removeClass('wished');
		$(el).addClass('animated');
		$(el).addClass('tada');
		$.post("/" + $('#token').attr('locale') + "/remove-wish/" + Cookies.get('cart'), 
			{_token: $('#token').attr('content'), p: prod}, 
			function(data) {
				$('.my-wishes').html(data);
				$(el).css('opacity', 1);
			}
		);
	}else{
		$(el).addClass('wished');
		$(el).css('opacity', 0.7);
		$(el).removeClass('animated');
		$(el).removeClass('tada');
		$.post("/" + $('#token').attr('locale') + "/wishes/" + Cookies.get('cart'), 
			{_token: $('#token').attr('content'), p: prod}, 
			function(data) {
				$('.my-wishes').html(data);
				$(el).css('opacity', 1);
			}
		);
	}	
}

$('#login-form button[type="submit"]').click(function(){
	if ($('#login-form #email').val() !== '' && $('#login-form #password').val() !== '') {
		if (isEmail($('#login-form #email').val())) {
			$(this).addClass('btn-loading');
			$.post("/" + $('#token').attr('locale') + "/login", {
				_token: $('#token').attr('content'), 
				email: $('#login-form #email').val(),
				password: $('#login-form #password').val(),
				remember: $('#login-form #remember').val()
			}).done(function(d){
				$(this).removeClass('btn-loading');
				window.location.href = "/" + $('#token').attr('locale') + "/account/profile/" + Cookies.get('cart');
			}).fail(function(d, status) {
				if (d.status == 404) {
					window.location.href = "/" + $('#token').attr('locale') + "/account/profile/" + Cookies.get('cart');
				}
				if (d.status == 200) {
					window.location.href = "/" + $('#token').attr('locale') + "/account/profile/" + Cookies.get('cart');
				}
				if (d.status == 302) {
					window.location.href = "/" + $('#token').attr('locale') + "/account/profile/" + Cookies.get('cart');
				}
				if (d.status == 422) {
					$('#login-form > .errors').html($('#token').attr('login-err'));
					if (typeof(d.responseJSON.errors.email) != 'undefined' && d.responseJSON.errors.email != null) {
						if (typeof(d.responseJSON.errors.email[0]) != 'undefined' && d.responseJSON.errors.email[0] != null){
							$('#login-form > .errors').append('<br><small>' + d.responseJSON.errors.email[0] + '</small>');
						}
						if (typeof(d.responseJSON.errors.email[1]) != 'undefined' && d.responseJSON.errors.email[1] != null){
							$('#login-form > .errors').append('<br><small>' + d.responseJSON.errors.email[1] + '</small>');
						}
					}

					if (typeof(d.responseJSON.errors.password) != 'undefined' && d.responseJSON.errors.password != null) {
						if (typeof(d.responseJSON.errors.password[0]) != 'undefined' && d.responseJSON.errors.password[0] != null){
							$('#login-form > .errors').append('<br><small>' + d.responseJSON.errors.password[0] + '</small>');
						}
						if (typeof(d.responseJSON.errors.password[1]) != 'undefined' && d.responseJSON.errors.password[1] != null){
							$('#login-form > .errors').append('<br><small>' + d.responseJSON.errors.password[1] + '</small>');
						}
					}
					$('#login-form button[type="submit"]').removeClass('btn-loading');
				}else{
					window.location.href = "/" + $('#token').attr('locale') + "/sign-in";
				}
			})
		}
	}
})


$('#register-form button[type="submit"]').click(function(){
	if ($('#register-form #password-confirm').val() !== '' && $('#register-form #rpassword').val() !== '' && $('#register-form #remail').val() !== '' && $('#register-form #name').val() !== '') {
		if (isEmail($('#register-form #remail').val())) {
			$(this).addClass('btn-loading');
			$.post("/" + $('#token').attr('locale') + "/register", {
				_token: $('#token').attr('content'), 
				email: $('#register-form #remail').val(),
				password: $('#register-form #rpassword').val(),
				name: $('#register-form #name').val(),
				password_confirmation: $('#register-form #password-confirm').val()
			}).done(function(d){
				$(this).removeClass('btn-loading');
				window.location.href = "/" + $('#token').attr('locale') + "/account/profile/" + Cookies.get('cart');
			}).fail(function(d, status) {
				if (d.status == 404) {
					window.location.href = "/" + $('#token').attr('locale') + "/account/profile/" + Cookies.get('cart');
				}
				if (d.status == 302) {
					window.location.href = "/" + $('#token').attr('locale') + "/account/profile/" + Cookies.get('cart');
				}
				if (d.status == 200) {
					window.location.href = "/" + $('#token').attr('locale') + "/account/profile/" + Cookies.get('cart');
				}
				if (d.status == 422) {
					$('#register-form > .errors').html($('#token').attr('login-err'));
					if (typeof(d.responseJSON.errors.email) != 'undefined' && d.responseJSON.errors.email != null) {
						if (typeof(d.responseJSON.errors.email[0]) != 'undefined' && d.responseJSON.errors.email[0] != null){
							$('#register-form > .errors').append('<br><small>' + d.responseJSON.errors.email[0] + '</small>');
						}
						if (typeof(d.responseJSON.errors.email[1]) != 'undefined' && d.responseJSON.errors.email[1] != null){
							$('#register-form > .errors').append('<br><small>' + d.responseJSON.errors.email[1] + '</small>');
						}
					}

					if (typeof(d.responseJSON.errors.password) != 'undefined' && d.responseJSON.errors.password != null) {
						if (typeof(d.responseJSON.errors.password[0]) != 'undefined' && d.responseJSON.errors.password[0] != null){
							$('#register-form > .errors').append('<br><small>' + d.responseJSON.errors.password[0] + '</small>');
						}
						if (typeof(d.responseJSON.errors.password[1]) != 'undefined' && d.responseJSON.errors.password[1] != null){
							$('#register-form > .errors').append('<br><small>' + d.responseJSON.errors.password[1] + '</small>');
						}
					}
					$('#register-form button[type="submit"]').removeClass('btn-loading');
				}
				else{
					window.location.href = "/" + $('#token').attr('locale') + "/sign-in";
				}
			})
		}
	}
})

function isEmail(email) {
  var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
  return regex.test(email);
}

$('.compare-btn-m').click(function(){
	let notinalist = $(this).data('notinalist');
	let inalist = $(this).data('inalist');

	let ico = $(this).find('i');

	if (ico.hasClass(notinalist)) {
		ico.removeClass(notinalist);
		ico.addClass(inalist);
	}else{
		ico.removeClass(inalist);
		ico.addClass(notinalist);
	}
})

$('#new-comment button[type="submit"]').click(function(){
	newComment();
});

$('#rate-send').click(function(){
	newRate();
});

function newComment()
{
	if ($('#review-email').val() !== '' && $('#review-author').val() !== '') {
		$.post("/" + $('#token').attr('locale') + "/add-comment", {
			_token: $('#token').attr('content'), 
			author: $('#review-author').val(),
			email: $('#review-email').val(),
			text: $('#review-text').val(),
			stars: $('#starts-review').val(),
			p: $('#new-comment input[name="p"]').val(),
			type: $('#new-comment input[name="type"]').val(),
			website: $('#review-website').val()
		}).done(function(d){
			var message = d && d.message ? d.message : d;
			$('#new-comment .alert').html(message);
			$('#new-comment .alert').show();
			$('#review-author').val('');
			$('#review-email').val('');
			$('#review-text').val('');
			$('#review-email').css('border', '1px solid #ced4da');
			$('#review-author').css('border', '1px solid #ced4da');
		}).fail(function(){
			$('#new-comment .alert').html($('#token').attr('review-invalid') || 'Ошибка отправки отзыва');
			$('#new-comment .alert').show();
		});
	}else{
		$('#review-email').css('border', '1px solid #cc3333');
		$('#review-author').css('border', '1px solid #cc3333');
	}
}

function newRate()
{
	if ($('#rate-send').data('sent') == 'd') {
		$.post("/" + $('#token').attr('locale') + "/rate", {
			_token: $('#token').attr('content'), 
			author: $('#rate-author').val(),
			email: $('#rate-email').val(),
			text: $('#rate-text').val(),
			stars: $('#starts-rate').val(),
			p: $('#new-comment input[name="p"]').val(),
			type: $('#new-comment input[name="type"]').val(),
			website: $('#review-website').val()
		}).done(function(d){
			$('#rate-send').css('color', 'green');
			setTimeout(function(){
				$('#rate-send').remove();
			}, 800)
			$('#rate-send').attr('data-sent', 'sent');
		}).fail(function(){
			$('#rate-send').css('color', '#cc3333');
		});
	}
}

function checkTabsActive(tab){
	$('.product-tabs .product-tabs__list .product-tabs__item--active').removeClass('product-tabs__item--active');
	$('.product-tabs .product-tabs__list a[href="#'+tab+'"]').addClass('product-tabs__item--active');
	$('.product-tabs__content .product-tabs__pane--active').removeClass('product-tabs__pane--active');
	$('.product-tabs__content #'+tab+'').addClass('product-tabs__pane--active');
}

$('.compare-btn-m').click(function(){
	$.post("/" + $('#token').attr('locale') + "/compare/" + Cookies.get('cart'), {
		_token: $('#token').attr('content'), 
		prod: $(this).data('compare')
	})
})

function rCartzVLXkWJjr2D5AEdae012subs(){
	if ($('.footer-newsletter__form .footer-newsletter__form-input').val() !== '') {
		$.post("/" + $('#token').attr('locale') + "/subscribe", {_token: $('#token').attr('content'), e: $('.footer-newsletter__form .footer-newsletter__form-input').val()},
			function(d){
				if (d == 'thankyou') {
					$('footer > div > div > div.site-footer__widgets > div > div.col-12.col-md-12.col-lg-4 > div > div:nth-child(2)').append('<div class="alert alert-success mt-2">'+ $('#token').attr('tthanks') +'</div>');
				}
				if (d == 'error') {
					$('footer > div > div > div.site-footer__widgets > div > div.col-12.col-md-12.col-lg-4 > div > div:nth-child(2)').append('<div class="alert alert-warning mt-2">'+ $('#token').attr('terror') +'</div>');
				}
			}
		);
	}
}

$('.footer-newsletter__form').on('submit', function(e){
	e.preventDefault();
	rCartzVLXkWJjr2D5AEdae012subs();
});

function loadSubCatsMobile(link, level, element){
	$.post("/" + $('#token').attr('locale') + "/get-sub-cats-mobile", {_token: $('#token').attr('content'), p: link},
		function(d){
			let html = '';
			if (level == '1') {
				html = '<div class="mobile-links__item-sub-links" data-collapse-content=""><ul class="mobile-links mobile-links--level--2">';
			}
			if (level == '2') {
				html = '<div class="" data-collapse-content=""><ul class="mobile-links--level--3">';
			}
			console.log(html);
			if (d.length > 0) {
				$.each(d, function(i, val){
					if (level == '1') { 
						html += '<li class="mobile-links__item" data-collapse-item="" data-category-link="' + $(element).parent().parent().data('category-link') + '/' + val.link + '">'+
							'<div class="mobile-links__item-title">'+
								'<a href="' + $(element).parent().parent().data('category-link') + '/' + val.link + '" class="mobile-links__item-link">' + val.name + '</a>'+
								'<button class="mobile-links__item-toggle" type="button" style="border:none;width:unset;" data-collapse-trigger="" onclick="loadSubCatsMobile(`' + val.link + '`, `2`, this)">' +
									'<svg class="mobile-links__item-arrow" width="12px" height="7px">' +
										'<use xlink:href="/images/sprite.svg#arrow-rounded-down-12x7"></use>' +
									'</svg>' +
								'</button>'
							'</div>' +
						'</li>';
					}
					if (level == '2') {
						html += '<li class="mobile-links__item">'+
							'<div class="mobile-links__item-title">'+
								'<a href="' + $(element).parent().parent().data('category-link') + '/' + val.link + '" class="mobile-links__item-link">' + val.name + '</a>'+
							'</div>' +
						'</li>';
					}
				});
			}else{
				window.location.href = $(element).parent().parent().data('category-link');
			}
			html += '</ul></div>';
			console.log($(element).parent().parent());
			if (level == '1') {
				$(element).parent().parent().append(html);
			}
			if (level == '2') {
				$(element).parent().parent().append(html);
			}
		}
	);
}

$(document).mouseup(function(e) {
    var container = $(".site-header__search");
    if (!container.is(e.target) && container.has(e.target).length === 0) {
    	if ($(".site-header__search .search-autocomplete-a").is(':visible')) {
    		$(".site-header__search .search-autocomplete-a").hide();
    	}
    }
});

$("div.site-header__search > div > form > input.search__input.mhsi01-f091safe1").keyup(function(){
	let before = $(this).val();

	setTimeout(function(){
		let now = $("div.site-header__search > div > form > input.search__input.mhsi01-f091safe1").val();
		
		if (now == before) {
			if (now.length > 1) {
				$.post("/" + $('#token').attr('locale') + "/live-search/" + now, {_token: $('#token').attr('content')},
					function(d){
						if (d.length > 0) {
							$('div.site-header__search > div > div > div.results').html('');
							$.each(d, function(i, e){
								let result = '';
								result += '<div class="livesearch-result-block">';
								result += '<a href="/' + $('#token').attr('locale') + '/product/' + e.link + '">';
								result += '<img src="' + e.avatar_cube + '" width="40">';
								result += '<div class="livesearch-result-block-inner">';
								result += '<div class="name">' + e.title;
								result += '<div class="starrs">';

								if (e.rating == 1) {
									result += '<i class="fa fa-star"></i>';
								}
								if (e.rating == 2) {
									result += '<i class="fa fa-star"></i><i class="fa fa-star"></i>';
								}
								if (e.rating == 3) {
									result += '<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>';
								}
								if (e.rating == 4) {
									result += '<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>';
								}
								if (e.rating == 5) {
									result += '<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>';
								}

								result += '</div>';
								result += '</div>';
								// result += '<div class="price" style="">' + e.price + ' ' + e.currency + '</div>';
								result += '</div>';
								result += '</a>';
								result += '</div>';

								$('div.site-header__search > div > div > div.results').append(result);
							})
                        } else {
                        	let nf = $('div.site-header__search > div > div > div.results').data('nothing');
							$('body > div.site > header.site__header.d-lg-block.d-none > div > div.site-header__middle.container > div.site-header__search > div > div > div.results').html('<div class="data-nothing">' + nf + '</div>');
                        }
					}
				);
			}
		}
		return;
	}, 400)
})

$(document).ready(function() {
	setTimeout(function(){
		$('#exitpopup_bg').show();
		$('#exitpopup').show();
	}, 15000)
});
