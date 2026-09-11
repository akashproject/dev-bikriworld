(function ($) {
    ("use strict");
    /*Header Account, Cart Dropdown*/
    $(document).on("click", function (event) {
        var $trigger = $(".box-dropdown-cart");
        if ($trigger !== event.target && !$trigger.has(event.target).length) {
            $(".dropdown-account").removeClass("dropdown-open");
            $(".dropdown-cart").removeClass("dropdown-open");
        }
    });

    $(".icon-account").on("click", function () {
        $(".dropdown-account").toggleClass("dropdown-open");
    });

    $(".icon-cart").on("click", function () {
        $(".dropdown-cart").toggleClass("dropdown-open");
    });

    /*-----Modal----*/
    $(".btn-quickview").on("click", function () {
        $(".modal").on("shown.bs.modal", function (e) {
            $(".product-image-slider-2").slick("setPosition");
            $(".slider-nav-thumbnails-2").slick("setPosition");
            if ($(window).width() > 768) {
                $(".product-image-slider-2 .slick-active img").elevateZoom({
                    zoomType: "inner",
                    cursor: "crosshair",
                    zoomWindowFadeIn: 500,
                    zoomWindowFadeOut: 750
                });
            }
        });
    });

    /*Fix Bootstrap 5 tab & slick slider*/
    $('button[data-bs-toggle="tab"]').on("shown.bs.tab", function (e) {
        $(".carausel-4-columns").slick("setPosition");
    });

    $(".image-left ul li").on("click", function () {
        var _img = $(this).find("img").attr("src");
        var _img_main = $(".image-main img");
        _img_main.attr("src", _img);
        $(".image-left ul li").removeClass("active");
        $(this).addClass("active");
    });
    $(".minus-cart").on("click", function () {
        var _parent = $(this).parents(".input-quantity");
        var _currentInput = _parent.find("input");
        var _number = parseInt(_currentInput.val());
        if (isNaN(_number)) _number = 1;
        var _min = parseInt(_currentInput.attr("min")) || 1;
        if (_number > _min) {
            _number = _number - 1;
        }
        _currentInput.val(_number);
        _currentInput.trigger('change');
    });
    $(".plus-cart").on("click", function () {
        var _parent = $(this).parents(".input-quantity");
        var _currentInput = _parent.find("input");
        var _number = parseInt(_currentInput.val());
        if (isNaN(_number)) _number = 0;
        var _max = parseInt(_currentInput.attr("max"));
        if (!isNaN(_max)) {
            if (_number < _max) {
                _number = _number + 1;
            } else {
                showNotification('Only ' + _max + ' items in stock.', 'error');
            }
        } else {
            if (_number >= 0) {
                _number = _number + 1;
            }
        }
        _currentInput.val(_number);
        _currentInput.trigger('change');
    });

    $(document).on("change input", ".input-quantity input", function() {
        var val = parseInt($(this).val());
        var max = parseInt($(this).attr("max"));
        var min = parseInt($(this).attr("min")) || 1;
        if (isNaN(val) || val < min) {
            $(this).val(min);
        } else if (!isNaN(max) && val > max) {
            $(this).val(max);
            showNotification('Only ' + max + ' items in stock.', 'error');
        }
    });

    $("ul.list-options label").on("click", function () {
        if (!$(this).hasClass("disabled")) {
            var _title = $(this).attr("title");
            console.log(_title);

            var _parent = $(this).parents(".box-product-style-size");
            let dataKey = $(this).attr("data-key");
            _parent.find(".name_" + dataKey).text(_title);

            _parent.find("ul.list-options label").removeClass("active");
            $(this).addClass("active");
        }
    });
    // SLick
    $(".product-image-slider").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: false,
        asNavFor: ".slider-nav-thumbnails"
    });

    $(".slider-nav-thumbnails").slick({
        slidesToShow: 5,
        slidesToScroll: 1,
        asNavFor: ".product-image-slider",
        dots: false,
        focusOnSelect: true,
        vertical: true,
        prevArrow: '<button type="button" class="slick-prev"><i class="fi-rs-arrow-small-left"></i></button>',
        nextArrow: '<button type="button" class="slick-next"><i class="fi-rs-arrow-small-right"></i></button>',
        responsive: [
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    vertical: false,
                }
            }
        ]
    });

    // Remove active class from all thumbnail slides
    $(".slider-nav-thumbnails .slick-slide").removeClass("slick-active");

    // Set active class to first thumbnail slides
    $(".slider-nav-thumbnails .slick-slide").eq(0).addClass("slick-active");

    // On before slide change match active thumbnail to current slide
    $(".product-image-slider").on("beforeChange", function (event, slick, currentSlide, nextSlide) {
        var mySlideNumber = nextSlide;
        $(".slider-nav-thumbnails .slick-slide").removeClass("slick-active");
        $(".slider-nav-thumbnails .slick-slide").eq(mySlideNumber).addClass("slick-active");
    });

    $(".product-image-slider").on("beforeChange", function (event, slick, currentSlide, nextSlide) {
        var img = $(slick.$slides[nextSlide]).find("img");
        $(".zoomWindowContainer,.zoomContainer").remove();
        $(img).elevateZoom({
            zoomType: "inner",
            cursor: "crosshair",
            zoomWindowFadeIn: 500,
            zoomWindowFadeOut: 750
        });
    });
    //Elevate Zoom
    if ($(".product-image-slider").length) {
        $(".product-image-slider .slick-active img").elevateZoom({
            zoomType: "inner",
            cursor: "crosshair",
            zoomWindowFadeIn: 500,
            zoomWindowFadeOut: 750
        });
    }
    var productDetails = function () {
        $slick_slider_1.slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            fade: false,
            asNavFor: ".slider-nav-thumbnails-2"
        });
        $slick_slider_2.slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            asNavFor: ".product-image-slider-2",
            dots: false,
            focusOnSelect: true,
            vertical: false,
            adaptiveHeight: false,
            prevArrow: '<button type="button" class="slick-prev"><i class="fi-rs-arrow-small-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="fi-rs-arrow-small-right"></i></button>'
        });

        // Remove active class from all thumbnail slides
        $(".slider-nav-thumbnails-2 .slick-slide").removeClass("slick-active");

        // Set active class to first thumbnail slides
        $(".slider-nav-thumbnails-2 .slick-slide").eq(0).addClass("slick-active");

        // On before slide change match active thumbnail to current slide
        $(".product-image-slider-2").on("beforeChange", function (event, slick, currentSlide, nextSlide) {
            var mySlideNumber = nextSlide;
            $(".slider-nav-thumbnails-2 .slick-slide").removeClass("slick-active");
            $(".slider-nav-thumbnails-2 .slick-slide").eq(mySlideNumber).addClass("slick-active");
        });

        $(".product-image-slider-2").on("beforeChange", function (event, slick, currentSlide, nextSlide) {
            var img = $(slick.$slides[nextSlide]).find("img");
            $(".zoomWindowContainer,.zoomContainer").remove();
            $(img).elevateZoom({
                zoomType: "inner",
                cursor: "crosshair",
                zoomWindowFadeIn: 500,
                zoomWindowFadeOut: 750
            });
        });
        //Elevate Zoom
        if ($(".product-image-slider-2").length) {
            $(".product-image-slider-2 .slick-active img").elevateZoom({
                zoomType: "inner",
                cursor: "crosshair",
                zoomWindowFadeIn: 500,
                zoomWindowFadeOut: 750
            });
        }
    };
    // Slide 2
    $(document).on("show.bs.modal", "#ModalQuickview", function () {
        if ($slick_slider_1.hasClass("slick-initialized")) $slick_slider_1.slick("unslick");
        if ($slick_slider_2.hasClass("slick-initialized")) $slick_slider_2.slick("unslick");
        setTimeout(function () {
            productDetails();
        }, 10);
    });
    $(document).on("hide.bs.modal", "#ModalQuickview", function () {
        setTimeout(function () {
            $(".zoomWindowContainer,.zoomContainer").remove();
        }, 10);
    });

    $(".btn-expand-more").on("click", function () {
        var _div_short = $(".display-text-short");
        var _btn_short = $(".btn-expand-more");
        if (_div_short.height() == 125) {
            _div_short.css("height", "auto");
            _btn_short.html("Less");
        } else {
            _div_short.css("height", "");
            _btn_short.html("More Details");
        }
    });

    // click color
    $(".list-color li a").on("click", function (e) {
        e.preventDefault();
        $(".list-color li a").removeClass("active");
        $(this).addClass("active");
    });

    function showNotification(message, type) {
        let container = $('#notification-container');
        if (container.length === 0) {
            container = $('<div id="notification-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px;"></div>');
            $('body').append(container);
        }

        let bg = type === 'success' ? '#4caf50' : '#f44336';
        let notification = $(`
            <div style="background: ${bg}; color: #fff; padding: 15px 25px; border-radius: 8px; font-family: sans-serif; font-size: 14px; font-weight: 500; box-shadow: 0 4px 12px rgba(0,0,0,0.15); min-width: 250px; opacity: 0; transform: translateY(-20px); transition: all 0.3s ease;">
                ${message}
            </div>
        `);

        container.append(notification);

        setTimeout(function () {
            notification.css({
                'opacity': '1',
                'transform': 'translateY(0)'
            });
        }, 10);

        setTimeout(function () {
            notification.css({
                'opacity': '0',
                'transform': 'translateY(-20px)'
            });
            setTimeout(function () {
                notification.remove();
            }, 300);
        }, 3000);
    }

    $('#add_to_cart_form').validate({
        rules: {
            quantity: {
                required: true,
                number: true,
                min: 1,
            },
        },
        messages: {
            quantity: {
                required: "Please enter quantity",
                number: "Please enter a valid number",
                min: "Please enter at least 1",
            },
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            error.addClass("text-danger");
            if (element.closest(".input-quantity").length) {
                element.closest(".box-quantity").after(error);
            } else if (element.closest(".form-group").length) {
                element.closest(".form-group").append(error);
            } else {
                element.after(error);
            }
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass("is-invalid");
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            var actionUrl = $(form).attr('action');
            var formData = $(form).serialize();

            var submitBtn = $(form).find('button[type="submit"]');
            var originalBtnText = submitBtn.text();
            submitBtn.prop('disabled', true).text('Adding...');
            console.log(formData);

            $.ajax({
                type: 'POST',
                url: actionUrl,
                data: formData,
                success: function (response) {
                    submitBtn.prop('disabled', false).text(originalBtnText);

                    try {
                        let cartItems = typeof response === 'string' ? JSON.parse(response) : response;
                        let cartCount = Object.keys(cartItems).length;
                        $('.icon-cart .number-item').text(cartCount);
                    } catch (e) {
                        console.error('Failed to parse cart items count', e);
                    }
                    submitBtn.prop('disabled', false).text('Added to cart ...');
                    showNotification('Product added to cart successfully!', 'success');
                },
                error: function (xhr) {
                    submitBtn.prop('disabled', false).text(originalBtnText);

                    let errorMsg = 'Failed to add product to cart. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    showNotification(errorMsg, 'error');
                }
            });
            return false;
        }
    });

    function updateProductVariant() {
        var form = $("#add_to_cart_form");
        var variantRoute = form.attr("data-variant-route");
        if (!variantRoute) return;

        var productId = form.find("input[name='product_id']").val();
        var variation = {};

        form.find(".option_value:checked").each(function () {
            var name = $(this).attr("name");
            var value = $(this).val();
            var match = name.match(/variation\[(.*?)\]/);
            if (match && match[1]) {
                variation[match[1]] = value;
            }
        });

        if (!productId || $.isEmptyObject(variation)) {
            return;
        }

        $.ajax({
            url: variantRoute,
            type: "POST",
            data: {
                _token: form.find("input[name='_token']").val(),
                product_id: productId,
                variation: variation
            },
            success: function (response) {
                var submitBtn = form.find('button[type="submit"]');
                var buyBtn = $("#direct_buy_now");
                var notifyBtn = $("#notify_me_btn");

                if (response.success && response.variant) {
                    var variant = response.variant;
                    form.find("input[name='variant_id']").val(variant.id);

                    if (variant.sale_price) {
                        $(".box-product-price .price-main").text("₹" + parseFloat(variant.sale_price).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                    }
                    if (variant.price) {
                        $(".box-product-price .price-line").text("₹" + parseFloat(variant.price).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                    }

                    if (variant.sku) {
                        $(".product-sku-span").text(variant.sku);
                    }

                    // Enforce quantity max set to variant stock
                    var qtyInput = form.find("input[name='quantity']");
                    var maxStock = parseInt(variant.stock) || 0;
                    qtyInput.attr("max", maxStock);
                    
                    var currentQty = parseInt(qtyInput.val()) || 1;
                    if (currentQty > maxStock && maxStock > 0) {
                        qtyInput.val(maxStock);
                    } else if (maxStock === 0) {
                        qtyInput.val(1);
                    }

                    // Stock check button visibility & Out of Stock UI elements
                    if (maxStock > 0) {
                        submitBtn.removeClass("d-none").prop('disabled', false).text('Add to cart');
                        buyBtn.removeClass("d-none").prop('disabled', false).text('Buy now');
                        notifyBtn.addClass("d-none");

                        $(".detail-gallery").removeClass("is-out-of-stock");
                        $(".detail-discount-label").removeClass("d-none");
                        $(".detail-stock-badge").addClass("d-none");
                        $(".detail-gallery .product-out-of-stock-band").addClass("d-none");
                        $(".box-product-price .stock-status-pill").addClass("d-none");
                    } else {
                        submitBtn.addClass("d-none");
                        buyBtn.addClass("d-none");
                        notifyBtn.removeClass("d-none");

                        $(".detail-gallery").addClass("is-out-of-stock");
                        $(".detail-discount-label").addClass("d-none");
                        $(".detail-stock-badge").removeClass("d-none");
                        $(".detail-gallery .product-out-of-stock-band").removeClass("d-none");
                        $(".box-product-price .stock-status-pill").removeClass("d-none");
                    }
                } else {
                    submitBtn.addClass("d-none");
                    buyBtn.addClass("d-none");
                    notifyBtn.addClass("d-none");
                    $(".box-product-price .price-main").text("Not Available");
                    $(".box-product-price .price-line").text("");
                    $(".product-sku-span").text("N/A");
                    form.find("input[name='variant_id']").val("");

                    $(".detail-gallery").addClass("is-out-of-stock");
                    $(".detail-discount-label").addClass("d-none");
                    $(".detail-stock-badge").removeClass("d-none");
                    $(".detail-gallery .product-out-of-stock-band").removeClass("d-none");
                    $(".box-product-price .stock-status-pill").removeClass("d-none");
                }
            },
            error: function (xhr) {
                var submitBtn = form.find('button[type="submit"]');
                var buyBtn = $("#direct_buy_now");
                var notifyBtn = $("#notify_me_btn");
                submitBtn.addClass("d-none");
                buyBtn.addClass("d-none");
                notifyBtn.addClass("d-none");
                $(".box-product-price .price-main").text("Not Available");
                $(".box-product-price .price-line").text("");
                $(".product-sku-span").text("N/A");
                form.find("input[name='variant_id']").val("");

                $(".detail-gallery").addClass("is-out-of-stock");
                $(".detail-discount-label").addClass("d-none");
                $(".detail-stock-badge").removeClass("d-none");
                $(".detail-gallery .product-out-of-stock-band").removeClass("d-none");
                $(".box-product-price .stock-status-pill").removeClass("d-none");
            }
        });
    }

    $(".option_value").on("change", function () {
        updateProductVariant();
    });

    $(document).on('click', '#direct_buy_now', function(e) {
        e.preventDefault();
        var form = $("#add_to_cart_form");
        if (!form.valid()) return;

        var actionUrl = form.attr('action');
        var formData = form.serialize();

        var buyBtn = $(this);
        var originalBtnText = buyBtn.text();
        buyBtn.prop('disabled', true).text('Processing...');

        $.ajax({
            type: 'POST',
            url: actionUrl,
            data: formData,
            success: function (response) {
                window.location.href = "/cart/checkout";
            },
            error: function (xhr) {
                buyBtn.prop('disabled', false).text(originalBtnText);
                let errorMsg = 'Failed to process purchase. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                showNotification(errorMsg, 'error');
            }
        });
    });

    $(document).on('click', '#notify_me_btn', function(e) {
        e.preventDefault();
        showNotification('You will be notified when this variant is back in stock!', 'success');
    });

})(jQuery);

$slick_slider_1 = $(".product-image-slider-2");
$slick_slider_2 = $(".slider-nav-thumbnails-2");
function initSlickQuickview() {
    $slick_slider_1.slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: false,
        asNavFor: ".slider-nav-thumbnails-2"
    });
    $slick_slider_2.slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        asNavFor: ".product-image-slider-2",
        dots: false,
        focusOnSelect: true,
        vertical: false,
        adaptiveHeight: false,
        prevArrow: '<button type="button" class="slick-prev"><i class="fi-rs-arrow-small-left"></i></button>',
        nextArrow: '<button type="button" class="slick-next"><i class="fi-rs-arrow-small-right"></i></button>'
    });

    // Remove active class from all thumbnail slides
    $(".slider-nav-thumbnails-2 .slick-slide").removeClass("slick-active");

    // Set active class to first thumbnail slides
    $(".slider-nav-thumbnails-2 .slick-slide").eq(0).addClass("slick-active");

    // On before slide change match active thumbnail to current slide
    $(".product-image-slider-2").on("beforeChange", function (event, slick, currentSlide, nextSlide) {
        var mySlideNumber = nextSlide;
        $(".slider-nav-thumbnails-2 .slick-slide").removeClass("slick-active");
        $(".slider-nav-thumbnails-2 .slick-slide").eq(mySlideNumber).addClass("slick-active");
    });

    $(".product-image-slider-2").on("beforeChange", function (event, slick, currentSlide, nextSlide) {
        var img = $(slick.$slides[nextSlide]).find("img");
        $(".zoomWindowContainer,.zoomContainer").remove();
        $(img).elevateZoom({
            zoomType: "inner",
            cursor: "crosshair",
            zoomWindowFadeIn: 500,
            zoomWindowFadeOut: 750
        });
    });
    //Elevate Zoom
    if ($(".product-image-slider-2").length) {
        $(".product-image-slider-2 .slick-active img").elevateZoom({
            zoomType: "inner",
            cursor: "crosshair",
            zoomWindowFadeIn: 500,
            zoomWindowFadeOut: 750
        });
    }

    /* Address Card Selection Toggle */
    $(document).on("change", ".address-radio-input", function () {
        var selectedVal = $(this).val();
        $(".address-radio-input").each(function () {
            var card = $(this).closest(".address-card");
            if (card.length) {
                if (this.checked) {
                    card.addClass("active");
                } else {
                    card.removeClass("active");
                }
            }
        });

        if (selectedVal === "new") {
            $("#new-address-form-wrapper").slideDown(200);
            $(".new-addr-input").attr("required", "required");
        } else {
            $("#new-address-form-wrapper").slideUp(200);
            $(".new-addr-input").removeAttr("required");
        }
    });
}

/* Auto-submit product filter form on checkbox change */
$(document).ready(function() {
    $('#filter-form').find('input[type="checkbox"]').on('change', function() {
        $('#filter-form').submit();
    });
});
