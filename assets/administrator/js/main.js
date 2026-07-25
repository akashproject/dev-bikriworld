/**
 * Main
 */

'use strict';

let menu, animate, imageId, imagePath, fieldId, lectureField;
let BulkSelect = false;

(function () {
  // Initialize menu
  //-----------------

  let layoutMenuEl = document.querySelectorAll('#layout-menu');
  layoutMenuEl.forEach(function (element) {
    menu = new Menu(element, {
      orientation: 'vertical',
      closeChildren: false
    });
    // Change parameter to true if you want scroll animation
    window.Helpers.scrollToActive((animate = false));
    window.Helpers.mainMenu = menu;
  });

  // Initialize menu togglers and bind click on each
  let menuToggler = document.querySelectorAll('.layout-menu-toggle');
  menuToggler.forEach(item => {
    item.addEventListener('click', event => {
      event.preventDefault();
      window.Helpers.toggleCollapsed();
    });
  });

  // Display menu toggle (layout-menu-toggle) on hover with delay
  let delay = function (elem, callback) {
    let timeout = null;
    elem.onmouseenter = function () {
      // Set timeout to be a timer which will invoke callback after 300ms (not for small screen)
      if (!Helpers.isSmallScreen()) {
        timeout = setTimeout(callback, 300);
      } else {
        timeout = setTimeout(callback, 0);
      }
    };

    elem.onmouseleave = function () {
      // Clear any timers set to timeout
      document.querySelector('.layout-menu-toggle').classList.remove('d-block');
      clearTimeout(timeout);
    };
  };
  if (document.getElementById('layout-menu')) {
    delay(document.getElementById('layout-menu'), function () {
      // not for small screen
      if (!Helpers.isSmallScreen()) {
        document.querySelector('.layout-menu-toggle').classList.add('d-block');
      }
    });
  }

  // Display in main menu when menu scrolls
  let menuInnerContainer = document.getElementsByClassName('menu-inner'),
    menuInnerShadow = document.getElementsByClassName('menu-inner-shadow')[0];
  if (menuInnerContainer.length > 0 && menuInnerShadow) {
    menuInnerContainer[0].addEventListener('ps-scroll-y', function () {
      if (this.querySelector('.ps__thumb-y').offsetTop) {
        menuInnerShadow.style.display = 'block';
      } else {
        menuInnerShadow.style.display = 'none';
      }
    });
  }

  // Init helpers & misc
  // --------------------

  // Init BS Tooltip
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Accordion active class
  const accordionActiveFunction = function (e) {
    if (e.type == 'show.bs.collapse' || e.type == 'show.bs.collapse') {
      e.target.closest('.accordion-item').classList.add('active');
    } else {
      e.target.closest('.accordion-item').classList.remove('active');
    }
  };

  const accordionTriggerList = [].slice.call(document.querySelectorAll('.accordion'));
  const accordionList = accordionTriggerList.map(function (accordionTriggerEl) {
    accordionTriggerEl.addEventListener('show.bs.collapse', accordionActiveFunction);
    accordionTriggerEl.addEventListener('hide.bs.collapse', accordionActiveFunction);
  });

  // Auto update layout based on screen size
  window.Helpers.setAutoUpdate(true);

  // Toggle Password Visibility
  window.Helpers.initPasswordToggle();

  // Speech To Text
  window.Helpers.initSpeechToText();

  // Manage menu expanded/collapsed with templateCustomizer & local storage
  //------------------------------------------------------------------

  // If current layout is horizontal OR current window screen is small (overlay menu) than return from here
  if (window.Helpers.isSmallScreen()) {
    return;
  }

  window.Helpers.setCollapsed(true, false);

  jQuery('.open-popup-link').magnificPopup({
    type: 'inline',
    midClick: true,
    mainClass: 'mfp-fade'
  });

  jQuery(document).ready(function () {
    // Initialize select2 on the multi-select fields
    jQuery('.select2-multi-generate').select2({
      placeholder: 'Search and select values',
      allowClear: true
    });

    // Toggle configuration container and disabled state
    jQuery('.config-toggle-btn').on('change', function () {
      var card = jQuery(this).closest('.config-card');
      var selectContainer = card.find('.variation-select-container');
      var selectEl = card.find('.select2-multi-generate');

      if (jQuery(this).is(':checked')) {
        card.addClass('active');
        selectContainer.slideDown(200);
        selectEl.prop('disabled', false);
      } else {
        card.removeClass('active');
        selectContainer.slideUp(200);
        selectEl.prop('disabled', true);
        selectEl.val(null).trigger('change'); // clear values
      }
    });
  });


  jQuery(".image-thumbnail-container").on("click", '.image-thumbnail', function () {
    imageId = jQuery(this).attr("data-id");
    imagePath = jQuery(this).children("img").attr("src");
    if (!BulkSelect) {
      jQuery(".image-thumbnail").removeClass("active");
    }
    jQuery(this).toggleClass("active");
  });

  jQuery(".image-profile").on("click", function () {
    fieldId = jQuery(this).children("input").attr("id");
  });

  jQuery(".removeImage").on("click", function () {
    jQuery(this).parent().children().children("img").attr("src", "https://dummyimage.com/150x150?text=Add%20Image");
    jQuery(this).parent().children().children("input").val("");
  });
})();

function setMedia() {
  console.log(fieldId);

  $("#" + fieldId).val(imageId);
  $("#" + fieldId).parent().children("img").attr("src", imagePath)
  $.magnificPopup.close();
}

function getCitiesByStateId(event) {
  let state_id = event.value;
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  $.ajax({
    url: `${globalUrl}administrator/get-city-by-state-id`,
    type: "post",
    data: {
      state_id: state_id,
    },
    success: function (result) {
      let htmlContent = '<option value="">Select City</option>';
      $.each(result, function (key, data) {
        htmlContent += '<option value="' + data.id + '"> ' + data.name + ' </option>';
      });
      jQuery("#city_id").html(htmlContent);
    }
  });
}

const getVariationsByConfigId = (config_id) => {
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  $.ajax({
    url: `${globalUrl}administrator/get-variations-by-config-id`,
    type: "post",
    data: {
      config_id: config_id,
    },
    success: function (result) {
      let htmlContent = '<option value="">Select Variation</option>';
      $.each(result.variations, function (key, data) {
        htmlContent += '<option value="' + data.id + '"> ' + data.name + ' </option>';
      });
      jQuery("#variation_id").html(htmlContent);
    }
  });
}

const loadVariations = (selectElement) => {
  let configId = selectElement.value;
  let row = selectElement.closest('.product-variation-row');
  let variationSelect = row.querySelector('.variation-select');

  if (!configId) {
    variationSelect.innerHTML = '<option value=""> Select Variation </option>';
    return;
  }

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $.ajax({
    url: `${globalUrl}administrator/get-variations-by-attribute-id`,
    type: "post",
    data: {
      config_id: configId,
    },
    success: function (result) {
      let htmlContent = '<option value="">Select Variation</option>';
      $.each(result.variations, function (key, data) {
        htmlContent += '<option value="' + data.id + '"> ' + data.name + ' </option>';
      });
      variationSelect.innerHTML = htmlContent;
    },
    error: function (xhr, status, error) {
      console.error("Failed to load variations:", error);
    }
  });
}

const addMoreVariation = () => {
  let container = document.getElementById('product-variation-rows-container');
  let rows = container.querySelectorAll('.product-variation-row');
  if (rows.length === 0) return;

  let newRow = rows[0].cloneNode(true);

  // Reset values in cloned row
  newRow.querySelector('.get-variations').value = '';
  newRow.querySelector('.variation-select').innerHTML = '<option value=""> Select Variation </option>';

  // Show the remove button in the cloned row
  let removeBtn = newRow.querySelector('.remove-variation-btn');
  if (removeBtn) {
    removeBtn.style.display = 'inline-block';
  }

  container.appendChild(newRow);
}

const removeVariationRow = (buttonElement) => {
  let row = buttonElement.closest('.product-variation-row');
  row.remove();
}

const deleteVariant = (uuid) => {
  if (confirm('Are you sure you want to delete this variant?')) {
    document.getElementById('delete-variant-uuid').value = uuid;
    document.getElementById('delete-variant-form').submit();
  }
}

const deleteAllVariants = () => {
  if (confirm('WARNING: Are you sure you want to delete ALL variants for this product? This action cannot be undone.')) {
    document.getElementById('delete-all-variants-form').submit();
  }
}

const clearVariantMedia = (type, variantId) => {
  var inputId = type === 'image' ? 'variant_image_' + variantId : 'variant_video_' + variantId;
  var inputEl = jQuery('#' + inputId);
  if (inputEl.length) {
    inputEl.val('');
    var defaultText = type === 'image' ? 'No Img' : 'No Vid';
    inputEl.parent().find('img').attr('src', 'https://dummyimage.com/45x45?text=' + encodeURIComponent(defaultText));
    // Remove the clear button
    inputEl.parent().parent().find('.btn-link').remove();
  }
}

const deleteAllConfigurations = () => {
  if (confirm('WARNING: Are you sure you want to delete ALL configurations for this device? This action cannot be undone.')) {
    document.getElementById('delete-all-configurations-form').submit();
  }
}

// Helper function to generate slug from title
function slugify(text) {
  if (!text) return '';
  return text
    .toString()
    .toLowerCase()
    .trim()
    .replace(/[\s\_\-]+/g, '-')           // Replace spaces, underscores, and hyphens with a single hyphen
    .replace(/[^\w\-]+/g, '')             // Remove all non-word chars except hyphen
    .replace(/\-\-+/g, '-')               // Replace multiple hyphens with single hyphen
    .replace(/^-+/, '')                   // Trim hyphens from start
    .replace(/-+$/, '');                  // Trim hyphens from end
}

$(document).ready(function () {
  // Auto-fill slug, meta_title, and meta_description on title input change
  $(document).on('input change', '#title', function () {
    var titleVal = $(this).val();
    $('#slug').val(slugify(titleVal));
    $('#meta_title').val(titleVal);
    $('#meta_description').val(titleVal);
  });

  // Initialize Select2 searchable dropdown for Item selection if available
  if ($('#item_id').length && $.fn.select2) {
    $('#item_id').select2({
      placeholder: "Select Item",
      allowClear: true,
      width: '100%'
    });
  }

  // Handle item selection to auto-fill title
  $(document).on('change select2:select', '#item_id', function () {
    var selectedItemId = $(this).val();
    var selectedItemText = $(this).find("option:selected").text().trim();

    if (selectedItemId && $('#title').length) {
      if ($('#title').val() === '') {
        $('#title').val(selectedItemText).trigger('input');
      }
    }
  });
});