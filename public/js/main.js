! function(t) {
    "use strict";
    let e = !1;
    try {
        const t = Object.defineProperty({}, "passive", {
            get: function() {
                e = !0
            }
        });
        window.addEventListener("test", null, t)
    } catch (t) {}
    let i = null;

    function o() {
        return "rtl" === (null === i && (i = getComputedStyle(document.body).direction), i)
    }
    t(function() {
        t(".input-number").customNumber()
    }), t(function() {
        t(".topbar-dropdown__btn").on("click", function() {
            t(this).closest(".topbar-dropdown").toggleClass("topbar-dropdown--opened")
        }), t(document).on("click", function(e) {
            t(".topbar-dropdown").not(t(e.target).closest(".topbar-dropdown")).removeClass("topbar-dropdown--opened")
        })
    }), t(function() {
        t(".indicator--trigger--click .indicator__button").on("click", function(e) {
            e.preventDefault();
            const i = t(this).closest(".indicator");
            i.is(".indicator--opened") ? i.removeClass("indicator--opened") : (i.addClass("indicator--opened"), i.find(".drop-search__input").focus())
        }), t(".indicator--trigger--click .drop-search__input").on("keydown", function(e) {
            27 === e.which && t(this).closest(".indicator").removeClass("indicator--opened")
        }), t(document).on("click", function(e) {
            t(".indicator").not(t(e.target).closest(".indicator")).removeClass("indicator--opened")
        })
    }), t(function() {
        t(".product-tabs").each(function(e, i) {
            t(".product-tabs__list", i).on("click", ".product-tabs__item", function(e) {
                e.preventDefault();
                const o = t(this),
                    n = t(".product-tabs__pane" + t(this).attr("href"), i);
                n.length && (t(".product-tabs__item").removeClass("product-tabs__item--active"), o.addClass("product-tabs__item--active"), t(".product-tabs__pane").removeClass("product-tabs__pane--active"), n.addClass("product-tabs__pane--active"))
            });
            const o = t(".product-tabs__item--active", i),
                n = t(".product-tabs__item:first", i);
            o.length ? o.trigger("click") : n.trigger("click")
        })
    }), t(function() {
        t(".nav-panel__nav-links .nav-links__item").on("mouseenter", function() {
            const e = t(this).find(".nav-links__megamenu");
            if (e.length) {
                const i = e.offsetParent().width(),
                    n = e.width();
                if (o()) {
                    const o = i - (t(this).position().left + t(this).width()),
                        s = Math.round(Math.min(o, i - n));
                    e.css("right", s + "px")
                } else {
                    const o = t(this).position().left,
                        s = Math.round(Math.min(o, i - n));
                    e.css("left", s + "px")
                }
            }
        })
    }), t(function() {
        const e = t(".mobile-header__search");
        e.length && (t(".indicator--mobile-search .indicator__button").on("click", function() {
            e.is(".mobile-header__search--opened") ? e.removeClass("mobile-header__search--opened") : (e.addClass("mobile-header__search--opened"), e.find("input")[0].focus())
        }), e.find(".mobile-header__search-button--close").on("click", function() {
            e.removeClass("mobile-header__search--opened")
        }), document.addEventListener("click", function(i) {
            t(i.target).closest(".indicator--mobile-search, .mobile-header__search").length || e.removeClass("mobile-header__search--opened")
        }, !0))
    }), t(function() {
        const i = function(e) {
            const i = this;
            e.data("departmentsInstance", i), this.element = e, this.body = this.element.find(".departments__body"), this.button = this.element.find(".departments__button"), this.mode = this.element.is(".departments--fixed") ? "fixed" : "normal", this.fixedBy = t(this.element.data("departments-fixed-by")), this.fixedHeight = 0, "fixed" === this.mode && this.fixedBy.length && (this.fixedHeight = this.fixedBy.offset().top - this.body.offset().top + this.fixedBy.outerHeight(), this.body.css("height", this.fixedHeight + "px")), this.button.on("click", function(t) {
                i.clickOnButton(t)
            }), t(".departments__links-wrapper", this.element).on("transitionend", function(e) {
                "height" === e.originalEvent.propertyName && (t(this).css("height", ""), t(this).closest(".departments").removeClass("departments--transition"))
            }), document.addEventListener("click", function(e) {
                i.element.not(t(e.target).closest(".departments")).each(function() {
                    i.element.is(".departments--opened") && i.element.data("departmentsInstance").close()
                })
            }, !0)
        };
        i.prototype.clickOnButton = function(t) {
            t.preventDefault(), this.element.is(".departments--opened") ? this.close() : this.open()
        }, i.prototype.setMode = function(t) {
            this.mode = t, "normal" === this.mode && (this.element.removeClass("departments--fixed"), this.element.removeClass("departments--opened"), this.body.css("height", "auto")), "fixed" === this.mode && (this.element.addClass("departments--fixed"), this.element.addClass("departments--opened"), this.body.css("height", this.fixedHeight + "px"))
        }, i.prototype.close = function() {
            if (this.element.is(".departments--fixed")) return;
            const t = this.element.find(".departments__links-wrapper"),
                e = t.height();
            t.css("height", e + "px"), this.element.addClass("departments--transition").removeClass("departments--opened"), t.css("height", "")
        }, i.prototype.open = function() {
            const t = this.element.find(".departments__links-wrapper"),
                e = t.height();
            this.element.addClass("departments--transition").addClass("departments--opened");
            const i = t.height();
            t.css("height", e + "px"), t.css("height", i + "px")
        };
        const o = new i(t(".departments")),
            n = t(".nav-panel--sticky");
        if (n.length) {
            const t = o.mode,
                i = n.offset().top;
            let s = !1;
            window.addEventListener("scroll", function() {
                window.pageYOffset > i ? s || (n.addClass("nav-panel--stuck"), s = !0, "fixed" === t && o.setMode("normal")) : s && (n.removeClass("nav-panel--stuck"), s = !1, "fixed" === t && o.setMode("fixed"))
            }, !!e && {
                passive: !0
            })
        }
    }), t(function() {
        t("#departments-cat-menu").hover(function() {
            if (t(this).hasClass("categories-loaded"));
            else {
                t(this).addClass("categories-loaded");
                let e = t(this).data("token"),
                    i = t(this).data("locale"),
                    o = [];
                t.each(t(this).find("[data-category-id]"), function(e, i) {
                    o.push(t(this).data("category-id"))
                }), t.post(`/${i}/sub-categories`, {
                    _token: e,
                    categories: o
                }).done(function(e) {
                    t.each(e, function(e, i) {
                        if (void 0 !== i.data && i.data.length > 0) {
                            let o = t(".departments__subitem" + e).parent("li").data("category-link");
                            t(".departments__subitem" + e).html(`<div class="megamenu megamenu--departments" style="background-image:url(${i.pic});background-size:contain">` + '<div class="row"><div class="col-6"><ul class="megamenu__links megamenu__links--level--0 masonry-with-columns" style="max-height:310px"></ul></div></div></div>'), t.each(i.data, function(i, n) {
                                0 != n.name && (t(".departments__subitem" + e + " ul.megamenu__links").append('<li class="megamenu__item megamenu__item-parent-' + i + ' masonry-ul-column" style="padding-right:10px"><a href="' + o + "/" + n.link + '">' + n.name + '</a><ul class="sub-ul"></ul></li>'), void 0 !== n.children[0] && n.children[0].length > 0 && t.each(n.children[0], function(s, a) {
                                    t(".departments__subitem" + e + " ul.megamenu__links .megamenu__item-parent-" + i + " > .sub-ul").append('<li><a href="' + o + "/" + n.link + "/" + a.link + '">' + a.name + "</a></li>")
                                }))
                            })
                        } else t('li[data-category-id="' + e + '"] .departments__link-arrow').hide()
                    })
                }), t(this).data("token", "")
            }
        })
    }), t(function() {
        t(".block-slideshow__body .owl-carousel").owlCarousel({
            items: 1,
            nav: !1,
            dots: !0,
            lazyLoad: !0,
            autoplay: !0,
            loop: !0,
            autoplayHoverPause: !0,
            singleItem: !0
        })
    }), t(function() {
        t(".owl-banners").owlCarousel({
            items: 1,
            nav: !1,
            dots: !0,
            loop: !0,
            lazyLoad: !0,
            autoplay: !0,
            autoplayTimeout: 12e3,
            autoplayHoverPause: !0
        })
    }), t(function() {
        t(".owl-similars").owlCarousel({
            items: 1,
            nav: !1,
            dots: !0,
            loop: !0,
            lazyLoad: !0,
            autoplay: !0,
            autoplayTimeout: 12e3,
            autoplayHoverPause: !0
        })
    }), t(function() {
        t(".block-posts").each(function() {
            const e = t(this).data("layout"),
                i = {
                    margin: 30,
                    nav: !1,
                    dots: !1,
                    loop: !0,
                    rtl: o()
                },
                n = t(".block-posts__slider .owl-carousel");
            n.owlCarousel(t.extend({}, i, {
                "grid-nl": {
                    responsive: {
                        992: {
                            items: 3
                        },
                        768: {
                            items: 2
                        },
                        0: {
                            items: 1
                        }
                    }
                },
                "list-sm": {
                    responsive: {
                        992: {
                            items: 2
                        },
                        0: {
                            items: 1
                        }
                    }
                }
            }[e])), t(this).find(".block-header__arrow--left").on("click", function() {
                n.trigger("prev.owl.carousel", [500])
            }), t(this).find(".block-header__arrow--right").on("click", function() {
                n.trigger("next.owl.carousel", [500])
            })
        })
    }), t(function() {
        t(".teammates .owl-carousel").owlCarousel({
            nav: !1,
            dots: !0,
            rtl: o(),
            responsive: {
                768: {
                    items: 3,
                    margin: 32
                },
                380: {
                    items: 2,
                    margin: 24
                },
                0: {
                    items: 1
                }
            }
        })
    });
    const n = {
        cancelPreviousModal: function() {},
        clickHandler: function() {
            const e = t("#quickview-modal"),
                i = t(this),
                o = i.is(".product-card__quickview--preload");
            let s = t(this).data("lnk");
            if (n.cancelPreviousModal(), o) return;
            i.addClass("product-card__quickview--preload");
            let a = null;
            const c = setTimeout(function() {
                a = t.ajax({
                    url: "/quick/" + s,
                    success: function(t) {
                        n.cancelPreviousModal = function() {}, i.removeClass("product-card__quickview--preload"), e.find(".modal-content").html(t), e.find(".quickview__close").on("click", function() {
                            e.modal("hide"), e.find(".modal-content").html("")
                        }), e.modal("show")
                    }
                })
            }, 500);
            n.cancelPreviousModal = function() {
                i.removeClass("product-card__quickview--preload"), a && a.abort(), clearTimeout(c)
            }
        }
    };
    t(function() {
        t("#quickview-modal");
        t(".product-card__quickview").on("click", function() {
            n.clickHandler.apply(this, arguments)
        })
    });
    const s = {
        cancelPreviousModal: function() {},
        clickHandler: function() {
            const e = t("#quickview-modal"),
                i = t(this),
                o = i.is(".product-addtocart-preload");
            let n = t(this).data("lnk"),
                a = i.find(".buy-text").data("bought"),
                c = i.find(".buy-text").data("buy");
            if (s.cancelPreviousModal(), o) return;
            i.find("i").remove(), i.prepend('<i class="fas fa-dolly cart-update"></i>'), i.find(".buy-text").html(a), i.css("transition", "0.2s"), i.addClass("product-addtocart-preload"), t(".cart-fast-preview").addClass("product-card__quickview--preload"), t(".cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list").addClass("product-card__quickview--preload");
            let r = null;
            const l = setTimeout(function() {
                r = t.ajax({
                    url: "/" + t("#token").attr("locale") + "/cart/1/" + n + "/" + Cookies.get("cart"),
                    method: "POST",
                    data: {
                        _token: t("#token").attr("content")
                    },
                    success: function(o) {
                        s.cancelPreviousModal = function() {}, i.removeClass("product-addtocart-preload"), t.post("/" + t("#token").attr("locale") + "/cart-update/" + Cookies.get("cart"), {
                            _token: t("#token").attr("content")
                        }, function(e) {
                            t(".cart-fast-preview").removeClass("product-card__quickview--preload"), t(".cart-fast-preview > a > span > .indicator__value").html(e.length), t(".cart-fast-preview .indicator__value2").html(e.length), t(".cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list").html("");
                            let i = 0;
                            t.each(e, function(o) {
                                i += parseFloat(e[o].price) * (parseInt(e[o].quantity) || 1), t(".cart-amount").html(i), t(".cart-amount").append(" " + t("#token").attr("currency")), t(".cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list").append(`<div class="dropcart__product"><div class="dropcart__product-image"><a href="${t("#token").attr("locale")}/product/${e[o].link}"><img src="${e[o].avatar_cube}" alt="${e[o].title}"></a></div><div class="dropcart__product-info"><div class="dropcart__product-name"><a href="${t("#token").attr("locale")}/product/${e[o].link}">${e[o].title}</a></div><ul class="dropcart__product-options"><li></li></ul><div class="dropcart__product-meta"><span class="dropcart__product-quantity">${e[o].quantity}</span> x <span class="dropcart__product-price">${e[o].price_formatted || e[o].price}</span></div></div><button type="button" onclick="rCartzVLXkWJjr2D5AEda('${e[o].link}', this);$(this).addClass('product-card__quickview--preload')" class="dropcart__product-remove btn btn-light btn-sm btn-svg-icon"><svg width="10px" height="10px"><use xlink:href="/images/sprite.svg#cross-10"></use></svg></button></div>`)
                            }), t(".cart-fast-preview > .indicator__dropdown > .dropcart > .dropcart__products-list").removeClass("product-card__quickview--preload"), rCartzVLXkWJjr2D5AEda25D(parseInt(e.length))
                        }), setTimeout(function() {
                            i.find(".buy-text").html(c), i.find("i").remove(), i.prepend('<i class="fas fa-shopping-basket cart-update"></i>'), i.css("transition", "0s")
                        }, 8e3), e.find(".modal-content").html(o), e.find(".quickview__close").on("click", function() {
                            e.modal("hide"), e.find(".modal-content").html("")
                        }), e.find(".quickview__close-continue").on("click", function() {
                            e.modal("hide"), e.find(".modal-content").html("")
                        }), e.modal("show")
                    }
                })
            }, 400);
            s.cancelPreviousModal = function() {
                i.removeClass("product-card__quickview--preload"), r && r.abort(), clearTimeout(l)
            }
        }
    };
    t(function() {
        t("#quickview-modal");
        t(".product-card__addtocart").on("click", function() {
            s.clickHandler.apply(this, arguments)
        })
    }), t(function() {
        t(".block-brands-carousel__slider").each(function() {
            const e = t(this).data("layout"),
                i = {
                    items: 4,
                    margin: 17,
                    nav: !1,
                    autoplay: !0,
                    dots: !1,
                    loop: !0,
                    stagePadding: 1,
                    rtl: o()
                },
                s = t(".owl-carousel", this);
            let a = function() {};
            s.owlCarousel(t.extend({}, i, {
                "grid-4": {
                    responsive: {
                        1200: {
                            items: 8
                        },
                        992: {
                            items: 5.5
                        },
                        768: {
                            items: 4
                        },
                        576: {
                            items: 3
                        },
                        420: {
                            items: 3
                        },
                        0: {
                            items: 2
                        }
                    }
                }
            }[e])), t(this).find(".block-header__group").on("click", function(e) {
                const i = t(this).closest(".block-brands-carousel");
                if (e.preventDefault(), t(this).is(".block-header__group--active")) return;
                let o;
                a(), i.addClass("block-brands-carousel--loading"), t(this).closest(".block-header__groups-list").find(".block-header__group--active").removeClass("block-header__group--active"), t(this).addClass("block-header__group--active"), o = setTimeout(function() {
                    let e = i.find('.owl-carousel .owl-item:not(".cloned") .block-brands-carousel__column');
                    const o = e.get(),
                        s = [];
                    for (; o.length > 0;) {
                        const t = Math.floor(Math.random() * o.length),
                            e = o.splice(t, 1)[0];
                        s.push(e)
                    }
                    e = t(s), i.find(".owl-carousel").trigger("replace.owl.carousel", [e]).trigger("refresh.owl.carousel").trigger("to.owl.carousel", [0, 0]), t(".product-card__quickview", i).on("click", function() {
                        n.clickHandler.apply(this, arguments)
                    }), i.removeClass("block-brands-carousel--loading")
                }, 100), a = function() {
                    clearTimeout(o), a = function() {}
                }
            }), t(this).find(".block-header__arrow--left").on("click", function() {
                s.trigger("prev.owl.carousel", [500])
            }), t(this).find(".block-header__arrow--right").on("click", function() {
                s.trigger("next.owl.carousel", [500])
            })
        })
    }), t(function() {
        t(".block-products-carousel").each(function() {
            const e = t(this).data("layout"),
                i = {
                    items: 4,
                    margin: 14,
                    nav: !1,
                    dots: !1,
                    loop: !0,
                    stagePadding: 1,
                    rtl: o()
                },
                s = t(".owl-carousel", this);
            let a = function() {};
            s.owlCarousel(t.extend({}, i, {
                "grid-4": {
                    responsive: {
                        1200: {
                            items: 4,
                            margin: 14
                        },
                        992: {
                            items: 4,
                            margin: 10
                        },
                        768: {
                            items: 3,
                            margin: 10
                        },
                        576: {
                            items: 2,
                            margin: 10
                        },
                        475: {
                            items: 2,
                            margin: 10
                        },
                        0: {
                            items: 1
                        }
                    }
                },
                "grid-4-sm": {
                    responsive: {
                        1200: {
                            items: 4,
                            margin: 14
                        },
                        992: {
                            items: 3,
                            margin: 10
                        },
                        768: {
                            items: 3,
                            margin: 10
                        },
                        576: {
                            items: 2,
                            margin: 10
                        },
                        475: {
                            items: 2,
                            margin: 10
                        },
                        0: {
                            items: 1
                        }
                    }
                },
                "grid-promo": {
                	loop: false,
                    responsive: {
                        1200: {
                            items: 4,
                            margin: 10
                        },
                        992: {
                            items: 3,
                            margin: 10
                        },
                        768: {
                            items: 3,
                            margin: 10
                        },
                        505: {
                            items: 2.5,
                            margin: 10
                        },
                        430: {
                            items: 2,
                            margin: 10
                        },
                        0: {
                            items: 1.75
                        }
                    }
                },
                "grid-5": {
                    responsive: {
                        1240: {
                            items: 6,
                            margin: 10
                        },
                        1200: {
                            items: 5,
                            margin: 10
                        },
                        992: {
                            items: 4,
                            margin: 10
                        },
                        768: {
                            items: 3,
                            margin: 10
                        },
                        505: {
                            items: 2.5,
                            margin: 10
                        },
                        430: {
                            items: 2,
                            margin: 10
                        },
                        0: {
                            items: 1.75
                        }
                    }
                },
                horizontal: {
                    items: 3,
                    responsive: {
                        1200: {
                            items: 3,
                            margin: 14
                        },
                        992: {
                            items: 3,
                            margin: 10
                        },
                        768: {
                            items: 2,
                            margin: 10
                        },
                        576: {
                            items: 1
                        },
                        475: {
                            items: 1
                        },
                        0: {
                            items: 1
                        }
                    }
                }
            }[e])), t(this).find(".block-header__group").on("click", function(e) {
                const i = t(this).closest(".block-products-carousel");
                if (e.preventDefault(), t(this).is(".block-header__group--active")) return;
                let o;
                a(), i.addClass("block-products-carousel--loading"), t(this).closest(".block-header__groups-list").find(".block-header__group--active").removeClass("block-header__group--active"), t(this).addClass("block-header__group--active"), o = setTimeout(function() {
                    let e = i.find('.owl-carousel .owl-item:not(".cloned") .block-products-carousel__column');
                    const o = e.get(),
                        s = [];
                    for (; o.length > 0;) {
                        const t = Math.floor(Math.random() * o.length),
                            e = o.splice(t, 1)[0];
                        s.push(e)
                    }
                    e = t(s), i.find(".owl-carousel").trigger("replace.owl.carousel", [e]).trigger("refresh.owl.carousel").trigger("to.owl.carousel", [0, 0]), t(".product-card__quickview", i).on("click", function() {
                        n.clickHandler.apply(this, arguments)
                    }), i.removeClass("block-products-carousel--loading")
                }, 100), a = function() {
                    clearTimeout(o), a = function() {}
                }
            }), t(this).find(".block-header__arrow--left").on("click", function() {
                s.trigger("prev.owl.carousel", [500])
            }), t(this).find(".block-header__arrow--right").on("click", function() {
                s.trigger("next.owl.carousel", [500])
            })
        })
    });
    t(function() {
        t(".product").each(function() {
            const e = t(this).find(".product-gallery");
            e.length > 0 && function(e, i) {
                i = void 0 !== i ? i : "standard";
                const n = {
                        dots: !1,
                        margin: 10,
                        rtl: o()
                    },
                    s = t(e),
                    a = s.find(".product-gallery__featured .owl-carousel"),
                    c = s.find(".product-gallery__carousel .owl-carousel");
                a.owlCarousel({
                    items: 1,
                    dots: !1,
                    rtl: o()
                }).on("changed.owl.carousel", function(t) {
                    let e = t.item.index;
                    c.find(".product-gallery__carousel-item").removeClass("product-gallery__carousel-item--active").eq(e).addClass("product-gallery__carousel-item--active");
                    const i = c.find(".owl-item.active").length - 1,
                        o = c.find(".owl-item.active").first().index(),
                        n = c.find(".owl-item.active").last().index();
                    e > n && c.data("owl.carousel").to(e, 100, !0), e < o && c.data("owl.carousel").to(e - i, 100, !0)
                }), c.on("initialized.owl.carousel", function() {
                    c.find(".product-gallery__carousel-item").eq(0).addClass("product-gallery__carousel-item--active")
                }).owlCarousel(t.extend({}, n, {
                    standard: {
                        responsive: {
                            1200: {
                                items: 5
                            },
                            992: {
                                items: 4
                            },
                            768: {
                                items: 3
                            },
                            480: {
                                items: 5
                            },
                            380: {
                                items: 4
                            },
                            0: {
                                items: 3
                            }
                        }
                    },
                    sidebar: {
                        responsive: {
                            768: {
                                items: 4
                            },
                            480: {
                                items: 5
                            },
                            380: {
                                items: 4
                            },
                            0: {
                                items: 3
                            }
                        }
                    },
                    columnar: {
                        responsive: {
                            768: {
                                items: 4
                            },
                            480: {
                                items: 5
                            },
                            380: {
                                items: 4
                            },
                            0: {
                                items: 3
                            }
                        }
                    },
                    quickview: {
                        responsive: {
                            1200: {
                                items: 5
                            },
                            768: {
                                items: 4
                            },
                            480: {
                                items: 5
                            },
                            380: {
                                items: 4
                            },
                            0: {
                                items: 3
                            }
                        }
                    }
                }[i])), c.on("click", ".owl-item", function(e) {
                    e.preventDefault(), a.data("owl.carousel").to(t(this).index(), 300, !0)
                })
            }(e[0], t(this).data("layout"))
        })
    }), t(function() {
        t('[name="checkout_payment_method"]').on("change", function() {
            const e = t(this).closest(".payment-methods__item");
            t(this).closest(".payment-methods__list").find(".payment-methods__item").each(function(i, o) {
                const n = t(o),
                    s = n.find(".payment-methods__item-container");
                if (o !== e[0]) {
                    const t = s.height();
                    s.css("height", t + "px"), n.removeClass("payment-methods__item--active"), s.css("height", "")
                } else {
                    const t = s.height();
                    n.addClass("payment-methods__item--active");
                    const e = s.height();
                    s.css("height", t + "px"), s.css("height", e + "px")
                }
            })
        }), t(".payment-methods__item-container").on("transitionend", function(e) {
            "height" === e.originalEvent.propertyName && t(this).css("height", "")
        })
    }), t(function() {
        t("[data-collapse]").each(function(e, i) {
            const o = i,
                n = t(i).data("collapse-opened-class");
            t("[data-collapse-trigger]", o).on("click", function() {
                const e = t(this).closest("[data-collapse-item]"),
                    i = e.children("[data-collapse-content]"),
                    s = e.parents();
                if (s.slice(0, s.index(o) + 1).filter("[data-collapse-item]").css("height", ""), e.is("." + n)) {
                    const t = i.height();
                    i.css("height", t + "px"), e.removeClass(n), i.css("height", "")
                } else {
                    const t = i.height();
                    e.addClass(n);
                    const o = i.height();
                    i.css("height", t + "px"), i.css("height", o + "px")
                }
            }), t("[data-collapse-content]", o).on("transitionend", function(e) {
                "height" === e.originalEvent.propertyName && t(this).css("height", "")
            })
        })
    }), t(function() {
        t(".filter-price").each(function(e, i) {
            const n = t(i).data("min"),
                s = t(i).data("max"),
                a = t(i).data("from"),
                c = t(i).data("to"),
                r = i.querySelector(".filter-price__slider");
            noUiSlider.create(r, {
                start: [a, c],
                connect: !0,
                direction: o() ? "rtl" : "ltr",
                range: {
                    min: n,
                    max: s
                }
            });
            const l = [t(i).find(".filter-price__min-value")[0], t(i).find(".filter-price__max-value")[0]];
            r.noUiSlider.on("update", function(t, e) {
                l[e].innerHTML = t[e]
            })
        })
    }), t(function() {
        const e = t("body"),
            i = t(".mobilemenu");
        if (i.length) {
            const o = function() {
                    const t = e.width();
                    e.css("overflow", "hidden"), e.css("paddingRight", e.width() - t + "px"), i.addClass("mobilemenu--open")
                },
                n = function() {
                    e.css("overflow", "auto"), e.css("paddingRight", ""), i.removeClass("mobilemenu--open")
                };
            t(".mobile-header__menu-button").on("click", function() {
                o()
            }), t(".mobilemenu__backdrop, .mobilemenu__close").on("click", function() {
                n()
            })
        }
    }), t(function() {
        t('[data-toggle="tooltip"]').tooltip({
            trigger: "hover"
        })
    }), t(function() {
        t(".layout-switcher__button").on("click", function() {
            const e = t(this).closest(".layout-switcher"),
                i = t(this).closest(".products-view").find(".products-list");
            e.find(".layout-switcher__button").removeClass("layout-switcher__button--active"), t(this).addClass("layout-switcher__button--active"), i.attr("data-layout", t(this).attr("data-layout")), i.attr("data-with-features", t(this).attr("data-with-features"))
        })
    })
}(jQuery);
