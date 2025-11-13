//Select2
$(function () {
  $(".select2").select2();
  $(".select2bs4").select2({
    theme: "bootstrap4",
  });
});

// Loading
$(function () {
  $("#loading-wrapper").fadeOut(3000);
});

// Tooltip
$(function () {
  $('[data-toggle="tooltip"]').tooltip();
});
// Popover
$(function () {
  $('[data-toggle="popover"]').popover();
});

// to convert date to format yyyy-mm-dd
function convertDate(dateString) {
  var p = dateString.split(/\D/g);
  return [p[2], p[1], p[0]].join("-");
}

//General function to Load the Options of a given SELECT
function loadSelectOptions(selectId, tableId, valueField, nameFiled) {
  $(selectId)
    .empty()
    .append("<option>" + SELECT_OPTION + "</option>");
  $.ajax({
    url: base_url + "global_controller/loadSelect",
    dataType: "json",
    type: "POST",
    data: { tableName: tableId },
    success: function (response) {
      console.log(response);
      var options = "";
      if (tableId == "measuring_units") {
        for (var i = 0; i < response.length - 1; i++) {
          options +=
            '<option value="' +
            response[i][valueField] +
            '">' +
            response[i][nameFiled] +
            "(" +
            response[i]["code"] +
            ")" +
            "</option>";
        }
        options +=
          '<option value="' +
          response[response.length - 1][valueField] +
          '" selected>' +
          response[response.length - 1][nameFiled] +
          "(" +
          response[response.length - 1]["code"] +
          ")" +
          "</option>";
        $(selectId).html(options);
      } else {
        for (var i = 0; i < response.length - 1; i++) {
          options +=
            '<option value="' +
            response[i][valueField] +
            '">' +
            response[i][nameFiled] +
            "</option>";
        }
        options +=
          '<option value="' +
          response[response.length - 1][valueField] +
          '" selected>' +
          response[response.length - 1][nameFiled] +
          "</option>";
        $(selectId).html(options);
      }
    },
    error: function (xhr, status, error) {
      var errorMessage = xhr.status + ": " + xhr.statusText;
      alert("Error - " + errorMessage);
    },
  });
}

//General function to Load the Options of a given SELECT -- with condition
function loadSelectOptionsWithCondition(
  selectId,
  tableId,
  valueField,
  nameFiled,
  condition
) {
  $(selectId)
    .empty()
    .append("<option>" + SELECT_OPTION + "</option>");
  $.ajax({
    url: base_url + "global_controller/loadSelectWithCondition",
    dataType: "json",
    type: "POST",
    data: {
      tableName: tableId,
      condition: condition,
    },
    success: function (response) {
      var options = "";
      for (var i = 0; i < response.length - 1; i++) {
        options +=
          '<option value="' +
          response[i][valueField] +
          '">' +
          response[i][nameFiled] +
          "</option>";
      }
      options +=
        '<option value="' +
        response[response.length - 1][valueField] +
        '" selected>' +
        response[response.length - 1][nameFiled] +
        "</option>";
      $(selectId).html(options);
    },
    error: function (xhr, status, error) {
      var errorMessage = xhr.status + ": " + xhr.statusText;
      alert("Error - " + errorMessage);
    },
  });
}

// Textarea characters left
//$(function() {
document.addEventListener("DOMContentLoaded", function () {
  $("#characterLeft").text("140 characters left");
  $("#message").keydown(function () {
    var max = 140;
    var len = $(this).val().length;
    if (len >= max) {
      $("#characterLeft").text("You have reached the limit");
      $("#characterLeft").addClass("red");
      $("#btnSubmit").addClass("disabled");
    } else {
      var ch = max - len;
      $("#characterLeft").text(ch + " characters left");
      $("#btnSubmit").removeClass("disabled");
      $("#characterLeft").removeClass("red");
    }
  });
});

// Todo list
$(".todo-body").on("click", "li.todo-list", function () {
  $(this).toggleClass("done");
});

// Tasks
(function ($) {
  var checkList = $(".task-checkbox"),
    toDoCheck = checkList.children('input[type="checkbox"]');
  toDoCheck.each(function (index, element) {
    var $this = $(element),
      taskItem = $this.closest(".task-block");
    $this.on("click", function (e) {
      taskItem.toggleClass("task-checked");
    });
  });
})(jQuery);

// Tasks Important Active
$(".task-actions").on("click", ".important", function () {
  $(this).toggleClass("active");
});

// Tasks Important Active
$(".task-actions").on("click", ".star", function () {
  $(this).toggleClass("active");
});

// Warehouse Management Chart
// charts

document.addEventListener("DOMContentLoaded", function () {
  const canvas = document.getElementById("barChart");
  if (canvas) {
    const ctx = canvas.getContext("2d");
    const myChart = new Chart(ctx, {
      type: "bar",
      data: {
        labels: [
          WAREHOUSE_SPACE_LABEL,
          STORAGE_AREA_LABEL,
          SPACE_UTILIZATION_LABEL,
        ],
        datasets: [
          {
            label: "Dataset:Hide/show",
            data: [
              parseInt(TOTAL_WAREHOUSE_AREA),
              parseInt(STORAGE_AREA),
              parseInt(TOTAL_INVENTORY_VOLUME),
            ],
            backgroundColor: [
              "rgba(255, 99, 132, 0.2)",
              "rgba(54, 162, 235, 0.2)",
              "rgba(255, 206, 86, 0.2)",
            ],
            borderColor: [
              "rgba(255, 99, 132, 1)",
              "rgba(54, 162, 235, 1)",
              "rgba(255, 206, 86, 1)",
            ],
            borderWidth: 1,
          },
        ],
      },
      options: {
        scales: {
          yAxes: [
            {
              ticks: {
                beginAtZero: true,
              },
            },
          ],
        },
      },
    });
    // Rest of your Chart.js code here
  } else {
    console.error('Canvas element with id "barChart" not found.');
  }
});

$(document).ready(function () {
  $(".productStoragePosTable").dataTable();
  $("select[data-select2-id]").on("select2:opening", function (e) {
    // Check if select tag is readonly.
    if ($(this).attr("readonly") == "readonly") {
      e.preventDefault();
      $(this).select2("close");
      return false;
    }
  });

  // ADD NEW SUPPLIER FROM PRODUCT CREATING PAGE
  $("#newProduct_saveCategory").click(function () {
    var categoryName = $("#newProduct_categoryName").val();

    if (categoryName == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_CODE_NOT_FILLED,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      $("#newProduct_categoryName").focus();

      return false;
    }

    $.ajax({
      data: { categoryName: categoryName },
      type: "POST",
      dataType: "json",
      url: base_url + "product/saveNewCategory",
      success: function (result) {
        Swal.fire({
          title: "Success",
          text: "Category added successfully!",
          icon: "success",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        $("#addNewCategoryModal").modal("hide");
        // Populate the select dropdown
        var categoryDropdown = $("#modalProductCategory");
        categoryDropdown.html('<option value="">Select Category</option>');
        
        var categoryDropdownNew = $(".modalProductCategory");
        categoryDropdownNew.html('<option value="">Select Category</option>');

        $.each(result.categories, function (index, category) {
          categoryDropdown.append(
            '<option value="' +
              category.category_id +
              '"' +
              (category.category_id == result.rowId ? " selected" : "") +
              ">" +
              category.category_name +
              "</option>"
          );

          categoryDropdownNew.append(
            '<option value="' +
              category.category_id +
              '"' +
              (category.category_id == result.rowId ? " selected" : "") +
              ">" +
              category.category_name +
              "</option>"
          );
        });

        loadSelectOptions(
          ".productCategory",
          "product_categories",
          "category_id",
          "category_name"
        );

        loadSelectOptions(
          "#productCategory",
          "product_categories",
          "category_id",
          "category_name"
        );

        subcategoryselect(result.rowId);
      },
      error: function (xhr, status, error) {
        console.error("Error - " + xhr.status + ": " + xhr.statusText);
      },
    });
  });

  // ADD NEW UNIT FROM PRODUCT CREATING PAGE
  $("#newProduct_saveUnit").click(function () {
    var unitCode = $("#newProduct_unitCode").val();
    var unitName = $("#newProduct_unitName").val();

    //Check the inputs
    if (unitCode == "" || unitName == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      $("#newProduct_unitCode").focus();
      return false;
    }

    //SAVE New UNit
    $.ajax({
      data: {
        unitCode: unitCode,
        unitName: unitName,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "product/saveNewUnit",
      success: function (result) {
        alert(ALERT_UNIT_ADDED_SUCCESS);
        $("#addNewUnitModal").modal("hide");
        loadSelectOptions(
          "#productUnit",
          "measuring_units",
          "id",
          "designation"
        );
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  $("#newdepartment_add").click(function () {
    var department_name = $("#department_name").val();

    // Check if input is empty
    if (department_name == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      $("#department_name").focus();
      return false;
    }

    // Save New Department (Check for Duplicate)
    $.ajax({
      data: {
        department_name: department_name,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "product/saveNewDepartment",
      success: function (result) {
        if (result.status === "error") {
          Swal.fire({
            title: "Error",
            text: result.message,
            icon: "error",
            confirmButtonText: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
          return;
        }

        Swal.fire({
          title: "Success",
          text: "Department added successfully!",
          icon: "success",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        $("#addnewdepartment").modal("hide");

        var departmentDropdown = $("#department_id");
        departmentDropdown.html('<option value="">Select Category</option>');

        var departmentDropdownNew = $(".department_id");
        departmentDropdownNew.html('<option value="">Select Category</option>');

        $.each(result.department, function (index, department) {
          departmentDropdown.append(
            '<option value="' +
              department.department_name +
              '"' +
              (department.department_name == result.rowId ? " selected" : "") +
              ">" +
              department.department_name +
              "</option>"
          );

          departmentDropdownNew.append(
            '<option value="' +
              department.department_name +
              '"' +
              (department.department_name == result.rowId ? " selected" : "") +
              ">" +
              department.department_name +
              "</option>"
          );
        });

        loadSelectOptions(
          ".department_id",
          "department",
          "department_id",
          "department_name"
        );

        loadSelectOptions(
          "#department_id",
          "department",
          "department_id",
          "department_name"
        );
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // DISPLAY THE PRODUCT DIMENSIONS
  $("#productDim_products").change(function () {
    $("#productDim_length").val("");
    $("#productDim_width").val("");
    $("#productDim_height").val("");
    $("#productDim_weight").val("");
    $("#productDim_units").val("");
    var productId = $("#productDim_products").val();
    //Check the inputs
    if (productId == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      $("#productDim_products").focus();
      return false;
    }

    //Dispaly dimensions
    $.ajax({
      data: {
        productId: productId,
      },
      type: "POST",
      dataType: "json",
      beforeSend: function () {
        $("#saveDimensions").prop("disabled", true);
      },
      url: base_url + "product/displayDimensions",
      success: function (result) {
        $("#productDim_length").val(result.length_pr);
        $("#productDim_width").val(result.width_pr);
        $("#productDim_height").val(result.height_pr);
        $("#productDim_weight").val(result.weight_pr);
        $("#productDim_units").val(result.units_pr);
      },
      complete: function (data) {
        $("#saveDimensions").prop("disabled", false);
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  $(".productTable").on("click", ".pr_action", function () {
    var row = $(this).closest("tr");
    var productId = row.find(".action_productId").val();

    var job = confirm(ALERT_REMOVE_ROW);
    if (!job) {
      return false;
    }

    $.ajax({
      data: {
        productId: productId,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "product/activationAction",
      success: function (result) {
        window.location.href = base_url + "products";
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  //DEACTIVATED SUPPLIER PRODUCT
  $(".productTable").on("click", ".pr_supplier_action", function () {
    var row = $(this).closest("tr");
    var indice = $(this).closest("tr").index();
    var pr = "#action_productId" + (indice + 1);

    var productId = $(pr).val();
    job = confirm(ALERT_REMOVE_ROW);
    if (job != true) {
      //cancel the action of deactivating a product
      return false;
    } else {
      //deactivate product
      $.ajax({
        data: {
          productId: productId,
        },
        type: "POST",
        dataType: "json",
        url: base_url + "product/activationActionsupplier",
        success: function (result) {
          window.location.href = base_url + "suppliers/productlist";
        },
        error: function (xhr, status, error) {
          var errorMessage = xhr.status + ": " + xhr.statusText;
          alert("Error - " + errorMessage);
        },
      });
    }
  });

  $(".divRack").popover({
    title: "<h4>Newsletter Subscription</h4>",
    container: "body",
    placement: "bottom",
    html: true,
    content: function () {
      return $("#popover-form").html();
    },
  });

  $("#addStockBarcode").focusout(function (e) {
    var barcode = $("#addStockBarcode").val();
    //empty the stock qty if already not empty
    $("#addStockQty").val("");
    //empty the volume if already not empty
    $("#addStockRequiredVolume").val("");
    //empty the number of shelves if already not empty
    $("#addStockRequiredShelves").val("");
    //clear the table of storage locations
    $("#addStockLocationsTable").find("tr:gt(0)").remove();
    //hide the table of storage locations
    $(".collapse").collapse("hide");
    //hide the button collapse
    $("#addStockLocationsButton").hide();

    $.ajax({
      data: {
        barcode: barcode,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "product/getProductFromBarcode",
      success: function (result) {
        if (result.productId.length > 0) {
          console.log(result.productId);

          $("#errorBarcode").html("");
          $("#addStockProduct").select2("val", result.productId);
          $("#addStockBloc").removeClass("disabled-div");
          $("#addStockBloc").removeClass("disabled-bloc");

          $("#addStockBarcode1").val(barcode);
          $("#addStockProduct1").select2("val", result.productId);
          $("#addStockCurrentStock").val(result.productStock);
        } else {
          $("#errorBarcode").html(
            '<i class="fa fa-exclamation-triangle"></i> ' + ERROR_BARCODE
          );
          $("#addStockProduct").select2("val", result.productId);
          $("#addStockBloc").addClass("disabled-div");
          $("#addStockBloc").addClass("disabled-bloc");
          $("#addStockBarcode1").val("");
          $("#addStockProduct1").select2("val", "0");
          $("#addStockCurrentStock").val("");
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });

    e.preventDefault();
  });

  //calculate the added stock volume
  $("#addStockQty").keyup(function () {
    var productId = $("#addStockProduct1").val();
    var qty = $("#addStockQty").val();

    //clear the table of storage locations
    $("#addStockLocationsTable").find("tr:gt(0)").remove();
    //hide the table of storage locations
    $(".collapse").collapse("hide");

    //required volume
    $.ajax({
      data: {
        productId: productId,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "product/getProductVolume",
      success: function (result) {
        //total quantity volume
        var prodVolume = parseFloat(result.prodVolume) * parseFloat(qty);
        // number of shelves required = total volume / volume of a single shelf
        var storageVolume = Math.ceil(
          prodVolume / parseFloat(result.storVolume)
        );

        $("#addStockRequiredVolume").val(prodVolume.toFixed(2));
        $("#addStockRequiredShelves").val(storageVolume.toFixed(2));

        $("#addStockLocationsButton").show();

        $("#addStockLocationsButton").attr("data-id", 1);
        $("#saveProductStock").prop("type", "button");
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // code add 11/03/2025
  $(document).ready(function () {
    // Ensure the handler is bound even if scripts load before HTML
    $(document).off('click', '#saveProduct');
    $(document).on('click', '#saveProduct', function (event) {
      event.preventDefault();

      var isValid = true;
      var formData = new FormData($("#productaddform")[0]);
      var firstInvalidField = null; // To store the first invalid field

      var fields = [
        // qty is handled at stock level; validate only if such field is present
        { id: "productBarcode", errorClass: "productBarcode_error" },
        { id: "department_id", errorClass: "department_id_error" },
      ];

      var skuPartNumber = $("#sku_part_number").val().trim();
      var description = $("#description").val().trim();

      if (skuPartNumber === "" && description === "") {
        Swal.fire({
          title: "Alert",
          text: "Please select at least one field between SKU Part Number and Description.",
          icon: "warning",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
        return false;
      }

      // Only validate qty if the field exists on the page (some forms don't include it)
      if ($("#qty").length) {
        var qtyValue = $("#qty").val().trim();
        var qtyErrorElement = $(".qty_error");

        if (qtyValue === "" || isNaN(qtyValue)) {
          isValid = false;
          qtyErrorElement
            .html("This field is required!")
            .css({ color: "red", "font-size": "12px" });
          if (!firstInvalidField) firstInvalidField = $("#qty");
        } else if (parseFloat(qtyValue) <= 0) {
          Swal.fire({
            title: "Alert",
            text: "Quantity must be a positive number!",
            icon: "warning",
            confirmButtonText: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });

          isValid = false;
          qtyErrorElement
            .html("Quantity must be a positive number!")
            .css({ color: "red", "font-size": "12px" });
          if (!firstInvalidField) firstInvalidField = $("#qty");
        } else if (!/^\d+$/.test(qtyValue)) {
          Swal.fire({
            title: "Alert",
            text: "Quantity must be a whole number!",
            icon: "warning",
            confirmButtonText: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });

          isValid = false;
          qtyErrorElement
            .html("Quantity must be a whole number!")
            .css({ color: "red", "font-size": "12px" });
          if (!firstInvalidField) firstInvalidField = $("#qty");
        } else {
          qtyErrorElement.html("");
        }
      }

      fields.forEach(function (field) {
        var $el = $("#" + field.id);
        if (!$el.length) return; // skip missing fields
        var value = $el.val().trim();
        var errorElement = $("." + field.errorClass);

        if (value === "") {
          isValid = false;
          errorElement
            .html("This field is required!")
            .css({ color: "red", "font-size": "12px" });
          if (!firstInvalidField) firstInvalidField = $el;
        } else {
          errorElement.html("");
        }
      });

      if (!isValid) {
        if (firstInvalidField) firstInvalidField.focus();
        return false;
      }

      $.ajax({
        url: $("#productaddform").attr("action"),
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
          $("#saveProduct").prop("disabled", true).text("Submitting...");
        },
        success: function (response) {
          $("#saveProduct").prop("disabled", false).text("Save Product");

          if (response.success) {
            Swal.fire({
              title: "Success",
              text: "Product added successfully!",
              icon: "success",
              timer: 1200,
              showConfirmButton: false,
              allowOutsideClick: false,
            }).then(function(){
              if (typeof base_url !== 'undefined') {
                window.location.href = base_url + 'products';
              } else {
                window.location.href = '/products';
              }
            });
          } else {
            if (response.field === "productBarcode") {
              Swal.fire({
                title: "Alert",
                text: "Barcode already exits!",
                icon: "warning",
                confirmButtonText: "OK",
                allowEscapeKey: false,
                allowEnterKey: false,
                allowOutsideClick: false,
              });

              $(".productBarcode_error")
                .html(response.message)
                .css("color", "red");
            } else {
              alert("Error: " + response.message);
            }
            $(".quantityDiv").hide();
          }
        },
        error: function () {
          $("#saveProduct").prop("disabled", false).text("Save Product");
          alert("Something went wrong! Please try again.");
          $(".quantityDiv").hide();
        },
      });
    });

    // code add 26/03/2025
    $("#saveProductsupplier").click(function (event) {
      event.preventDefault();

      var isValid = true;
      var formData = new FormData($("#productaddformsupplier")[0]);
      var firstErrorField = null;

      var fields = [
        { id: "qty", errorClass: "qty_error" },
        { id: "productBarcode", errorClass: "productBarcode_error" },
        { id: "productCategory", errorClass: "productCategory_error" },
        { id: "productSubCategory", errorClass: "productSubCategory_error" },
        { id: "productName", errorClass: "productname_errror" },
        { id: "productUnit", errorClass: "product_unit_error" },
        // { id: "storagelocation", errorClass: "storagelocation_error" },
        { id: "supplierid", errorClass: "supplier_id_error" },
      ];

      var skuPartNumber = $("#sku_part_number").val().trim();
      var description = $("#description").val().trim();

      if (skuPartNumber === "" && description === "") {
        Swal.fire({
          title: "Alert",
          text: "Please select at least one field between SKU Part Number and Description.",
          icon: "warning",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        $("#sku_part_number").focus();
        return false;
      }

      fields.forEach(function (field) {
        var value = $("#" + field.id)
          .val()
          .trim();
        var errorElement = $("." + field.errorClass);

        if (field.id === "qty") {
          if (value === "" || isNaN(value) || parseInt(value) <= 0) {
            isValid = false;
            errorElement
              .html(
                "Please enter a valid quantity (only positive numbers allowed)!"
              )
              .css({
                color: "red",
                "font-size": "12px",
              });

            if (!firstErrorField) firstErrorField = $("#" + field.id);
          } else if (!/^\d+$/.test(value)) {
            Swal.fire({
              title: "Alert",
              text: "Quantity must be a whole number!",
              icon: "warning",
              confirmButtonText: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });

            isValid = false;
            errorElement.html("Quantity must be a whole number!").css({
              color: "red",
              "font-size": "12px",
            });

            if (!firstErrorField) firstErrorField = $("#" + field.id);
          } else {
            errorElement.html("");
          }
        } else {
          if (value === "") {
            isValid = false;
            errorElement.html("This field is required!").css({
              color: "red",
              "font-size": "12px",
            });

            if (!firstErrorField) firstErrorField = $("#" + field.id);
          } else {
            errorElement.html("");
          }
        }
      });

      if (!isValid) {
        firstErrorField.focus();
        return false;
      }

      $.ajax({
        url: $("#productaddformsupplier").attr("action"),
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        beforeSend: function () {
          $("#saveProductsupplier")
            .prop("disabled", true)
            .text("Submitting...");
        },
        success: function (response) {
          $("#saveProductsupplier")
            .prop("disabled", false)
            .text("Save Product");

          if (response.success) {
            Swal.fire({
              title: "Success",
              text: "Product added successfully!",
              icon: "success",
              confirmButtonText: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });

            location.reload();
          } else {
            if (response.field === "productBarcode") {
              Swal.fire({
                title: "Alert",
                text: "Barcode already exits!",
                icon: "warning",
                confirmButtonText: "OK",
                allowEscapeKey: false,
                allowEnterKey: false,
                allowOutsideClick: false,
              });
            }
          }
        },
        error: function () {
          $("#saveProductsupplier")
            .prop("disabled", false)
            .text("Save Product");
          alert("Something went wrong! Please try again.");
        },
      });
    });

    // edit supplier product 27/03/2025
    $("#saveProductsupplieredit").click(function (event) {
      event.preventDefault();

      var isValid = true;
      var firstErrorField = null;
      var formData = new FormData($("#producteditformsupplier")[0]);

      var fields = [
        { id: "qty", errorClass: "qty_error" },
        { id: "productBarcode", errorClass: "productBarcode_error" },
        { id: "productCategory", errorClass: "productCategory_error" },
        { id: "productSubCategory", errorClass: "productSubCategory_error" },
        { id: "productName", errorClass: "productname_errror" },
        { id: "productUnit", errorClass: "product_unit_error" },
        // { id: "storagelocation", errorClass: "storagelocation_error" },
        { id: "supplierid", errorClass: "supplier_id_error" },
      ];

      var skuPartNumber = $("#sku_part_number").val().trim();
      var description = $("#description").val().trim();

      if (skuPartNumber === "" && description === "") {
        Swal.fire({
          title: "Alert",
          text: "Please select at least one field between SKU Part Number and Description.",
          icon: "warning",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        return false;
      }

      fields.forEach(function (field) {
        var value = $("#" + field.id)
          .val()
          .trim();
        var errorElement = $("." + field.errorClass);

        if (field.id === "qty") {
          if (value === "" || isNaN(value) || parseInt(value) <= 0) {
            Swal.fire({
              title: "Alert",
              text: "Please enter a valid quantity (only positive whole numbers allowed)!",
              icon: "warning",
              confirmButtonText: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });

            isValid = false;
            errorElement
              .html(
                "Please enter a valid quantity (only positive whole numbers allowed)!"
              )
              .css({
                color: "red",
                "font-size": "12px",
              });

            if (!firstErrorField) {
              firstErrorField = $("#" + field.id);
            }
          } else if (!/^\d+$/.test(value)) {
            Swal.fire({
              title: "Alert",
              text: "Quantity must be a whole number!",
              icon: "warning",
              confirmButtonText: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });

            isValid = false;
            errorElement.html("Quantity must be a whole number!").css({
              color: "red",
              "font-size": "12px",
            });

            if (!firstErrorField) {
              firstErrorField = $("#" + field.id);
            }
          } else {
            errorElement.html("");
          }
        } else {
          if (value === "") {
            isValid = false;
            errorElement.html("This field is required!").css({
              color: "red",
              "font-size": "12px",
            });

            if (!firstErrorField) {
              firstErrorField = $("#" + field.id);
            }
          } else {
            errorElement.html("");
          }
        }
      });

      if (!isValid) {
        if (firstErrorField) {
          firstErrorField.focus();
        }
        return false;
      }

      $.ajax({
        url: $("#producteditformsupplier").attr("action"),
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        beforeSend: function () {
          $("#saveProductsupplieredit")
            .prop("disabled", true)
            .text("Submitting...");
        },
        success: function (response) {
          $("#saveProductsupplieredit")
            .prop("disabled", false)
            .text("Save Product");

          if (response.success) {
            location.reload();
          } else {
            if (response.message === "Barcode already exists!") {
              Swal.fire({
                title: "Alert",
                text: "Barcode already exits!",
                icon: "warning",
                confirmButtonText: "OK",
                allowEscapeKey: false,
                allowEnterKey: false,
                allowOutsideClick: false,
              });
            }
          }
        },
        error: function () {
          $("#saveProductsupplieredit")
            .prop("disabled", false)
            .text("Save Product");
          alert("Something went wrong! Please try again.");
        },
      });
    });
  });

  //DISPLAY BARCODE WHEN SELECTING A PRODUCT FROM THE LIST - ADD STOCK FORM --
  $("#addStockProduct").change(function () {
    var product = $("#addStockProduct").val();
    //empty the stock qty if already not empty
    $("#addStockQty").val("");

    $.ajax({
      data: {
        productId: product,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "product/getProductBarcode",
      success: function (result) {
        // Be defensive: result or fields may be undefined on first render
        var barcode = (result && result.productBarcode) ? String(result.productBarcode) : '';
        if (barcode.length > 0) {
          $("#errorBarcode").html("");
          $("#addStockBarcode").val(barcode);
          if (result && result.barcodeStartFrom !== undefined) {
            $("#addStockBarcode").attr("start-id", result.barcodeStartFrom);
          }
          $("#addStockBloc").removeClass("disabled-div");
          $("#addStockBloc").removeClass("disabled-bloc");

          $("#barcode_div").removeClass("disabled-bloc");
          $("#barcode_div").removeClass("disabled-div");

          $("#addStockBarcode1").val(barcode);
          if (result && result.productItemCode !== undefined) {
            $("#addStockSKU").val(result.productItemCode);
          }
          if (result && result.productId !== undefined) {
            $("#addStockProduct1").val(result.productId);
          }
          $("#hiddenSelectTwo").val(product);
          if (result && result.productStock !== undefined) {
            $("#addStockCurrentStock").val(result.productStock);
          }
        } else {
          $("#errorBarcode").html(
            '<i class="fa fa-exclamation-triangle"></i> ' + ERROR_BARCODE
          );

          $("#addStockBarcode").val("");
          $("#addStockBloc").addClass("disabled-div");
          $("#addStockBloc").addClass("disabled-bloc");
          $("#addStockBarcode1").val("");
          $("#addStockSKU").val("");
          $("#addStockProduct1").select2("val", "0");
          $("#addStockCurrentStock").val("");
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  //SELECT AN ITEM FROM THE LIST TO DISPLAY ITS MOVEMENTS
  $("#inventory_items").change(function () {
    $(".inventory-row").remove();
    var productId = $("#inventory_items").val();

    if (!productId) {
      // Clear table if no product selected
      if ($.fn.DataTable.isDataTable('#fixedHeader')) {
        $('#fixedHeader').DataTable().clear().draw();
      }
      return;
    }

    $.ajax({
      data: {
        productId: productId,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "product/productMvt",
      success: function (response) {
        // Clear existing data
        $(".productMvtTable tbody").empty();
        $(".productMvtTable tbody").append(response);
        
        // Destroy existing DataTable if it exists
        if ($.fn.DataTable.isDataTable('#fixedHeader')) {
          $('#fixedHeader').DataTable().destroy();
        }
        
        // Reinitialize DataTable with new data
        var table = $('#fixedHeader').DataTable({
          fixedHeader: true,
          ordering: false, 
          pageLength: 25,
          language: {
            lengthMenu: DT_DISPLAY + "_MENU_" + DT_RECORDS,
            info: DT_SHOWING + "_PAGE_" + DT_OF + "_PAGES_",
            search: DT_SEARCH,
            paginate: {
              previous: DT_PREVIOUS,
              next: DT_NEXT,
            }
          },
          dom: 'Bfrtip',
          buttons: [
            { extend: 'copyHtml5', text: '<i class="fa fa-copy"></i> ' + DT_COPY_ROWS },
            { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> ' + DT_EXPORT_EXCEL },
            { extend: 'csvHtml5', text: '<i class="fa fa-file-excel-o"></i> ' + DT_EXPORT_CSV },
            {
              extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i> ' + DT_EXPORT_PDF,
              customize: function (doc) {
                // Loop through each row and remove the first and last column
                doc.content[1].table.body.forEach(function (row) {
                  row.splice(0, 1); // Remove the first column
                  row.splice(-1, 1); // Remove the last column
                });
              }
            },
            { extend: 'print', text: '<i class="fa fa-print"></i> ' + DT_PRINT }
          ]
        });
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // ADD PRODUCT TO TRANSFER
  $("#addProductToTransferTable").click(function () {
    var prId = $("#transferProducts").val();
    var qty = $("#transferQty").val();

    //Check the inputs
    if (prId == "" || qty == "" || qty == 0) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    // this is to check if the selected product is already exist in the table or not
    var item = document.getElementsByName("transferPrId[]");
    var tbody = document.querySelector("#transferProductList tbody");
    var nbRows = tbody.querySelectorAll("tr").length;
    var itemExist = false;
    for (i = 0; i < nbRows; i++) {
      if (item[i].value == prId) {
        itemExist = true;
        Swal.fire({
          title: ALERT_alert,
          text: ALERT_FIELD_EMPTY,
          icon: "warning",
          button: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
        return false;
      }
    }

    //Add the product
    $.ajax({
      data: {
        prId: prId,
        qty: qty,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "transfer/addProductToTransfer",
      success: function (result) {
        if (result == "notenoughstock") {
          Swal.fire({
            title: ALERT_alert,
            text: ALERT_NOT_ENOUGH_STOCK,
            icon: "warning",
            button: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
        } else {
          $("#transferProductList tbody").append(result);
          // Enable the save transfer button
          $("#saveTransfer").prop("disabled", false);
        }
        //clear fields
        $("#transferProducts").val(null).trigger("change");
        $("#transferQty").val("");
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  //remove current row from table
  $("#transferProductList").on("click", ".removeRow", function () {
    var row = $(this).closest("tr");
    var indice = $(this).closest("tr").index();
    job = confirm(ALERT_REMOVE_ROW);
    if (job != true) {
      return false;
    } else {
      row.remove();
      //if no rows in the table, then disable the save transfer button
      var tbody = document.querySelector("#transferProductList tbody");
      var nbRows = tbody.querySelectorAll("tr").length;
      if (nbRows == 0) {
        $("#saveTransfer").prop("disabled", true);
      }
    }
  });

  //remove current row from table
  $("#lpoProductList").on("click", ".removeRow", function () {
    var row = $(this).closest("tr");
    var indice = $(this).closest("tr").index();
    job = confirm(ALERT_REMOVE_ROW);
    if (job != true) {
      return false;
    } else {
      row.remove();
      //if no rows in the table, then disable the save lpo button
      var tbody = document.querySelector("#lpoProductList tbody");
      var nbRows = tbody.querySelectorAll("tr").length;
      if (nbRows == 0) {
        $("#saveLpo").prop("disabled", true);
      }
    }
  });

  //remove current row from table
  $("#packageBarcode_productList").on("click", ".removeRow", function () {
    var row = $(this).closest("tr");
    var indice = $(this).closest("tr").index();
    job = confirm(ALERT_REMOVE_ROW);
    if (job != true) {
      return false;
    } else {
      row.remove();
      //if no rows in the table, then disable the generate button
      var tbody = document.querySelector("#packageBarcode_productList tbody");
      var nbRows = tbody.querySelectorAll("tr").length;
      if (nbRows == 0) {
        $("#packageBarcode_generateBarcode").prop("disabled", true);
      }
    }
  });

  //remove current row from table
  $("#custOrderProductList").on("click", ".removeRow", function () {
    var row = $(this).closest("tr");
    var indice = $(this).closest("tr").index();
    job = confirm(ALERT_REMOVE_ROW);
    if (job != true) {
      return false;
    } else {
      row.remove();
      //if no rows in the table, then disable the generate button
      var tbody = document.querySelector("#custOrderProductList tbody");
      var nbRows = tbody.querySelectorAll("tr").length;
      if (nbRows == 0) {
        $("#saveCustOrder").prop("disabled", true);
      }
    }
  });

  //GET THE DESTINATION WAREHOUSE INFORMATION
  $("#destinationWarehouse").change(function () {
    var warehouseId = $("#destinationWarehouse").val();

    $.ajax({
      data: {
        warehouseId: warehouseId,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "transfer/getDestWarhInfo",
      success: function (response) {
        $("#destinationAddress").val(response.warehouseAddress);
        $("#destinationManager").val(response.contactName);
        $("#destinationPhone").val(response.contactPhone);

        // Append products
          var $select = $("#transferProducts");
          $select.empty();
          $select.append('<option value="">Select Product</option>');

          console.log(  Array.isArray(response.products));

          if ( Array.isArray(response.products) && response.products.length > 0 ) {
            var products = response.products;

            $.each(products, function (index, product) { 
              var desc = (product.description && String(product.description).trim().length)
                          ? String(product.description).trim()
                          : (product.product_name || "NA");
              var sku  = (product.sku_part_number && String(product.sku_part_number).trim().length)
                          ? String(product.sku_part_number).trim()
                          : "NA";
              // Clean and clamp description
              desc = desc.replace(/<[^>]*>/g, '').substring(0, 80);

              var option = `<option value="${product.product_id}">${desc} - ${sku}</option>`;
              $select.append(option);
            });

            $select.trigger("change");
          } else {
            Swal.fire({
              title: ALERT_alert,
              text: "No product available.",
              icon: "warning",
              confirmButtonText: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });
          }

        // ===============
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  //APPROVE PICKUP LOCATION FOR A TRANSFERRED PRODUCT
  $("#loadTransfer_savePickupLocations").click(function () {
    // get the number of the rows of the table
    var tbody = document.querySelector("#transferProductVolumeList tbody");
    var nbRows = tbody.querySelectorAll("tr").length;
    // Checked volumes
    var chosenVolumes = document.getElementsByName("chosenVolumes[]");
    // Volume to be picked up from the shelf
    var pickVolume = document.getElementsByName("pickedVolume[]");
    // Storage Row
    var storageRow = document.getElementsByName("currRow[]");
    // Storage Line
    var storageLine = document.getElementsByName("currLine[]");
    // Storage Shelf
    var storageShelf = document.getElementsByName("currShelf[]");
    var checkedStatus = false;
    var totalPickedVolume = 0;

    if (nbRows > 0) {
      //nbChecked => only checked items will be saved
      var nbChecked = [];
      // pickedVol => total volume picked up
      var pickedVol = 0;
      for (i = 0; i < nbRows; i++) {
        //if item checked => increment nbChecked and add the pickedup volume to pickedVol
        if (chosenVolumes[i].checked) {
          checkedStatus = true;
          pickedVol = pickedVol + parseFloat(pickVolume[i]);
          nbChecked.push(i);
        }
      }
      //if picked volume is greater than the product volume
      if (pickedVol > parseFloat($("#pickupTransfer_prVolume").val())) {
        Swal.fire({
          title: ALERT_alert,
          text: ALERT_PICKED_VOLUME_OVER,
          icon: "warning",
          button: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
        return false;
        //if picked volume is less than the product volume
      } else if (pickedVol < parseFloat($("#pickupTransfer_prVolume").val())) {
        Swal.fire({
          title: ALERT_alert,
          text: ALERT_PICKED_VOLUME_LESS,
          icon: "warning",
          button: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
        return false;
        //if picked volume is equal to the product volume
      } else {
        //update the stock => remove the quantity approved for transfer
        $.ajax({
          data: {
            outQty: $("#pickupTransfer_prQty").val(),
            productId: $("#pickupTransfer_prId").val(),
            transferId: $("#pickupTransfer_trId").val(),
          },
          type: "POST",
          dataType: "json",
          url: base_url + "transfer/updateInventory",
          success: function (response) {
            $("#pickupTransfer_InventoryId").val(response);
          },
          error: function (xhr, status, error) {
            var errorMessage = xhr.status + ": " + xhr.statusText;
            alert("Error - " + errorMessage);
          },
        });
        //remove the reserved quantity from the temporary inventory
        $.ajax({
          data: {
            productId: $("#pickupTransfer_prId").val(),
            transferId: $("#pickupTransfer_trId").val(),
          },
          type: "POST",
          dataType: "json",
          url: base_url + "transfer/removeResTransferQty",
          success: function (response) {},
          error: function (xhr, status, error) {
            var errorMessage = xhr.status + ": " + xhr.statusText;
            alert("Error - " + errorMessage);
          },
        });

        //update the product in the "approved_transfer" table ==> set loaded to 1;
        $.ajax({
          data: {
            productId: $("#pickupTransfer_prId").val(),
            transferId: $("#pickupTransfer_trId").val(),
          },
          type: "POST",
          dataType: "json",
          url: base_url + "transfer/updateProductLoading",
          success: function (response) {},
          error: function (xhr, status, error) {
            var errorMessage = xhr.status + ": " + xhr.statusText;
            alert("Error - " + errorMessage);
          },
        });

        // update volume in storage locations
        var arr = [];
        for (i = 0; i < nbChecked.length; i++) {
          $.ajax({
            data: {
              inventory_id: $("#pickupTransfer_InventoryId").val(),
              transfer_id: $("#pickupTransfer_trId").val(),
              out_occ: pickVolume[nbChecked[i]].value,
              product_id: $("#pickupTransfer_prId").val(),
              row_occ: storageRow[nbChecked[i]].value,
              line_occ: storageLine[nbChecked[i]].value,
              shelf_occ: storageShelf[nbChecked[i]].value,
            },
            type: "POST",
            dataType: "json",
            url: base_url + "transfer/saveTransferPickup",
            success: function (response) {
              var items = parseInt($("#savedItems").val());
              $("#savedItems").val(items + 1);
            },
            error: function (xhr, status, error) {
              var errorMessage = xhr.status + ": " + xhr.statusText;
              alert("Error - " + errorMessage);
            },
          });
        }

        Swal.fire({
          title: ALERT_success,
          text: ALERT_PICKEDUP_SUCCESS,
          icon: "success",
          button: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
      }
      // window.location.href = base_url + "transfers/issued";
      $("#prVolumeLocationsModal").modal("hide");
      setTimeout(function () {
        location.reload();
      }, 1000);
    } else {
      //no storage locations found
      return false;
    }
  });

  // RECEPTION - GET PRODUCT INFO
  $("#receptionTrProduct").change(function () {
    var prId = $("#receptionTrProduct").val();
    var transferId = $("#receptionTrId").val();
    $("#receptionTrPrQty").val("");
    $("#receptionTrPrVolume").val("");
    $("#receptionTrPrShelves").val("");
    $("#receptionLocationsButton").addClass("div-hidden");
    $("#receptionLocationsTable tbody").html("");
    $("#saveTrReceptionLocations").addClass("div-hidden");
    $("#receptionLocations").hide();

    //Check the inputs
    if (prId == "" || transferId == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Add the product
    $.ajax({
      data: {
        productId: prId,
        transferId: transferId,
      },
      type: "POST",
      dataType: "json",
      beforeSend: function () {
        $("#receptionTrPrQty").val("");
        $("#receptionTrPrVolume").val("");
        $("#receptionTrPrShelves").val("");
        $("#receptionLocationsButton").addClass("div-hidden");
        $("#receptionLocationsTable tbody").html("");
        $("#saveTrReceptionLocations").addClass("div-hidden");
        $("#receptionLocations").hide();
      },
      url: base_url + "transfer/getReceptionDetails",
      success: function (result) {
        var maxShelfVolume = parseFloat(result.maxVolume);
        var prVolume = result.volume;

        $("#receptionTrPrQty").val(result.qty);
        $("#receptionTrPrVolume").val(prVolume.toFixed(2));
        $("#receptionTrPrShelves").val(
          Math.ceil(parseFloat(prVolume) / maxShelfVolume)
        );
        $("#receptionLocationsButton").removeClass("div-hidden");
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  //RECEPTION - fill table with locations and volumes
  $("#receptionLocationsButton").click(function () {
    var requiredVolume = $("#receptionTrPrVolume").val();
    var requiredShelves = $("#receptionTrPrShelves").val();
    if (requiredVolume == "" || requiredVolume == 0) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_VOLUME_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    if (requiredShelves == "" || requiredShelves == 0) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_SHELVES_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    $.ajax({
      data: {
        volume: requiredVolume,
        nbShelves: requiredShelves,
      },
      type: "POST",
      dataType: "json",
      beforeSend: function () {
        $("#receptionLocations").hide();
      },
      url: base_url + "product/addStockLocations",
      success: function (result) {
        $("#receptionLocationsTable tbody").html(result);
        $("#saveTrReceptionLocations").removeClass("div-hidden");
        $("#receptionLocations").show();
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  //ENABLE / DISABLE SUPPLIER
  $(".supplierTable").on("click", ".supp_action", function () {
    var row = $(this).closest("tr");

    var supplierId = row.find(".suppliers_hide_id").val();

    var job = confirm(ALERT_REMOVE_ROW);
    if (!job) return false;

    $.ajax({
      url: base_url + "supplier/activationAction",
      type: "POST",
      dataType: "json",
      data: { supplierId: supplierId },
      success: function (result) {
        window.location.href = base_url + "suppliers";
      },
      error: function (xhr, status, error) {
        alert("Error - " + xhr.status + ": " + xhr.statusText);
      },
    });
  });

  // NEW LPO - GET PRODUCTS OF SELECTED SUPPLIER
  $("#newLPOSupplier").change(function (e) {
    var supplierId = $("#newLPOSupplier").val();
    var supplierName = $("#newLPOSupplier option:selected").text();
    //Check the inputs
    if (supplierId == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    //Get products of the selected supplier
    $.ajax({
      data: {
        supplierId: supplierId,
      },
      type: "POST",
      dataType: "json",
      beforeSend: function () {
        $("#lpoProducts").empty();
        $("#lpoProductQty").val("");
        $("#lpoProductList").find("tr:gt(0)").remove();
        $("#saveLpo").prop("disabled", true);
        $("#newLpoAddProductDiv").addClass("disabled-div");
      },
      url: base_url + "product/getSupplierProducts",
      success: function (result) {
        if (result == "noproducts") {
          Swal.fire({
            title: ALERT_alert,
            text: ALERT_SUPPLIER_HAS_NO_PRODUCTS,
            icon: "warning",
            button: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
        } else {
          $("#lpoProducts").html(result);
        }
        $("#newLPO_productSupplierId").val(supplierId);
        $("#newLPO_productSupplierName").val(supplierName);
        $("#newLpoAddProductDiv").removeClass("disabled-div");
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // ADD NEW SUPPLIER FROM NEW LPO PAGE
  $("#newLPO_saveSupplier").click(function () {

    var supplierCode = $("#newLPO_supplierCode").val();
    var supplierName = $("#newLPO_supplierName").val();
    var supplierRegister = $("#newLPO_supplierRegister").val();
    var supplierPhone = $("#newLPO_supplierPhone").val();
    var supplierMobile = $("#newLPO_supplierMobile").val();
    var supplierAddress = $("#newLPO_supplierAddress").val();
    var supplierCity = $("#newLPO_supplierCity").val();
    var supplierCountry = $("#newLPO_supplierCountry").val();
    var supplierEmail = $("#newLPO_supplierEmail").val();
    var supplierStatus = $("#newLPO_supplierStatus").val();
    var warehouseId = $("#warehouseId").val();

    //Check the inputs
    if (
      supplierCode == "" ||
      supplierName == "" ||
      supplierRegister == "" ||
      supplierPhone == "" ||
      supplierMobile == "" ||
      supplierAddress == "" ||
      supplierCity == "" ||
      supplierCountry == "" ||
      supplierEmail == "" ||
      supplierStatus == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //SAVE New Supplier
    $.ajax({
      data: {
        supplierCode: supplierCode,
        supplierName: supplierName,
        supplierRegister: supplierRegister,
        supplierPhone: supplierPhone,
        supplierMobile: supplierMobile,
        supplierAddress: supplierAddress,
        supplierCity: supplierCity,
        supplierCountry: supplierCountry,
        supplierEmail: supplierEmail,
        supplierStatus: supplierStatus,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "supplier/saveNewSupplier",
      success: function (result) {
        Swal.fire({
          title: ALERT_SUPPLIER_ADDED_SUCCESS,
          text: ALERT_SUPPLIER_ADDED_SUCCESS,
          icon: "success",
          button: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
        $("#newLpo_newSupplierModal").modal("hide");
        
        loadSelectOptionsWithCondition(
          "#newLPOSupplier",
          "suppliers",
          "supplier_id",
          "full_name",
          "warehouse_id = " + warehouseId
        );
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // ADD NEW PRODUCT FROM NEW LPO PAGE
  $("#newLPO_saveProduct").click(function () {
    var productCode = $("#newLPO_productBarcode").val();
    var productName = $("#newLPO_productName").val();
    var productCategory = $("#newLPO_productCategory").val();
    var productSupplier = $("#newLPO_productSupplierId").val();
    var productUnit = $("#newLPO_productUnit").val();

    //Check the inputs
    if (
      productCode == "" ||
      productName == "" ||
      productCategory == "" ||
      productSupplier == "" ||
      productUnit == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //SAVE New Product
    $.ajax({
      data: {
        productCode: productCode,
        productName: productName,
        productCategory: productCategory,
        productSupplier: productSupplier,
        productUnit: productUnit,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "product/saveProductFromLPO",
      success: function (result) {
        if (result.msg == "productadded") {
          alert(ALERT_PRODUCT_ADDED_SUCCESS);
          $("#newLpo_newProductModal").modal("hide");
          $("#lpoProducts").html(result.supplierProducts);
        } else {
          Swal.fire({
            title: ALERT_alert,
            text: ALERT_PRODUCT_ADDED_FAILURE,
            icon: "warning",
            button: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // ADD PRODUCT TO ORDER TABLE
  $("#addProductToLpoTable").click(function () {
    var prId = $("#lpoProducts").val();
    var qty = $("#lpoProductQty").val();

    //Check the inputs
    if (prId == "" || qty == "" || qty == 0) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    // this is to check if the selected product is already exist in the table or not
    var item = document.getElementsByName("lpoPrId[]");
    var tbody = document.querySelector("#lpoProductList tbody");
    var nbRows = tbody.querySelectorAll("tr").length;
    var itemExist = false;
    for (i = 0; i < nbRows; i++) {
      if (item[i].value == prId) {
        itemExist = true;

        Swal.fire({
          title: ALERT_alert,
          text: ALERT_ITEM_EXIST,
          icon: "warning",
          button: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
        //clear fields
        $("#lpoProducts").val(null).trigger("change");
        $("#lpoProductQty").val("");
        return false;
      }
    }

    //Add the product
    $.ajax({
      data: {
        prId: prId,
        qty: qty,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "order/addProductToLPO",
      success: function (result) {
        $("#lpoProductList tbody").append(result);
        // Enable the save transfer button
        $("#saveLpo").prop("disabled", false);
        //clear fields
        $("#lpoProducts").val(null).trigger("change");
        $("#lpoProductQty").val("");
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  //ENABLE / DISABLE CUSTOMER
  $(".customerTable").on("click", ".cust_action", function () {
    var row = $(this).closest("tr");
    var indice = $(this).closest("tr").index();
    var cust = "#customers_custId" + (indice + 1);
    var custId = $(cust).val();
    job = confirm(ALERT_REMOVE_ROW);
    if (job != true) {
      //cancel the action of deactivating a customer
      return false;
    } else {
      //deactivate customer
      $.ajax({
        data: {
          custId: custId,
        },
        type: "POST",
        dataType: "json",
        url: base_url + "customer/activationAction",
        success: function (result) {
          window.location.href = base_url + "customers";
        },
        error: function (xhr, status, error) {
          var errorMessage = xhr.status + ": " + xhr.statusText;
          alert("Error - " + errorMessage);
        },
      });
    }
  });

  $("#custCustomer").change(function () {
    var custId = $("#custCustomer").val();

    if (custId === "") {
      $("#cpoProductDiv").addClass("disabled-bloc disabled-div");
    } else {
      $("#cpoProductDiv").removeClass("disabled-bloc disabled-div");

      $.ajax({
        url: base_url + "deliveries/customerfetch",
        type: "POST",
        dataType: "json",
        data: { custId: custId },
        success: function (response) {
          var $select = $("#custOrderProducts");
          $select.empty();
          $select.append('<option value="">Select Product</option>');

          if (
            response.status === "success" &&
            Array.isArray(response.products) &&
            response.products.length > 0
          ) {
            var products = response.products;

            $.each(products, function (index, product) { 
              var productSku = (product.sku_part_number && product.sku_part_number.trim() !== '') ? product.sku_part_number.trim() : '';
              var description = (product.description && product.description.trim() !== '') ? ' - ' + product.description.trim().substring(0, 80) : '';
              var productName = (product.product_name && product.product_name.trim() !== '') ? product.product_name.trim() : '';

              var displayText = '';
              if (productSku !== '') {
                displayText = productSku + description;
              } else if (productName !== '') {
                displayText = productName + description;
              }

              if (displayText !== '') {
                var option = `<option value="${product.product_id}">${displayText}</option>`;
                $select.append(option);
              }
            });

            $select.trigger("change");
          } else {
            Swal.fire({
              title: ALERT_alert,
              text: "No product available.",
              icon: "warning",
              confirmButtonText: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });
          }
        },
        error: function (xhr, status, error) {
          console.error("AJAX Error:", error);
        },
      });
    }
  });

  // ADD PRODUCT TO CUSTOMER ORDER
  $("#addProductToCustOrderTable").click(function () {
    var prId = $("#custOrderProducts").val();
    var qty = $("#custOrderQty").val();

    //Check the inputs
    if (prId == "" || qty == "" || qty == 0) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Check tha qty value if decimal
    if (!/^\d+$/.test(qty)) {
      Swal.fire({
        title: "Warning!",
        text: ALERT_QTY_ERROR,
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      if (qty < 0) {
        $("#custOrderQty").val("");
      }
      return false;
    }

    // this is to check if the selected product is already exist in the table or not
    var item = document.getElementsByName("orderPrId[]");
    var tbody = document.querySelector("#custOrderProductList tbody");
    var nbRows = tbody.querySelectorAll("tr").length;
    var itemExist = false;
    var existingRowIndex = -1;
    for (i = 0; i < nbRows; i++) {
      if (item[i].value == prId) {
        itemExist = true;
        existingRowIndex = i;
        break;
      }
    }

    // If product already exists, validate aggregate against stock before updating
    if (itemExist) {
      var existingQtyInput = tbody.querySelectorAll("input[name='orderPrQty[]']")[existingRowIndex];
      var existingQty = parseInt(existingQtyInput.value) || 0;
      var newQty = parseInt(qty) || 0;
      var totalQty = existingQty + newQty;
      
      // Ask server to validate aggregate using real-time stock
      $.ajax({
        data: {
          prId: prId,
          qty: newQty,
          alreadyQtyForProduct: existingQty
        },
        type: "POST",
        dataType: "json",
        url: base_url + "delivery/addProductToCustomerOrder",
        success: function (result) {
          if (result == "notenoughstock") {
            Swal.fire({
              title: ALERT_alert,
              text: ALERT_NOT_ENOUGH_STOCK,
              icon: "warning",
              button: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });
          } else {
            // Server accepted; update the existing row qty
      existingQtyInput.value = totalQty;
      var qtyCell = existingQtyInput.parentElement;
            var productUnit = qtyCell.textContent.split(' ').pop();
      var displayQty = Math.floor(Number(totalQty) || 0);
            qtyCell.innerHTML = '<input type="hidden" name="orderPrQty[]" value="' + displayQty + '">' + displayQty.toLocaleString() + ' ' + productUnit;
          }
          // Clear fields
      $("#custOrderProducts").val(null).trigger("change");
      $("#custOrderQty").val("");
        },
        error: function () {
          Swal.fire({ title: ALERT_alert, text: ALERT_NOT_ENOUGH_STOCK, icon: "warning" });
        }
      });
      return false;
    }

    //Add the product
    $.ajax({
      data: {
        prId: prId,
        qty: qty,
        alreadyQtyForProduct: 0
      },
      type: "POST",
      dataType: "json",
      url: base_url + "delivery/addProductToCustomerOrder",
      success: function (result) {
        if (result == "notenoughstock") {
          Swal.fire({
            title: ALERT_alert,
            text: ALERT_NOT_ENOUGH_STOCK,
            icon: "warning",
            button: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
        } else {
          $("#custOrderProductList tbody").append(result);
          // Enable the save transfer button
          $("#saveCustOrder").prop("disabled", false);
        }
        //clear fields
        $("#custOrderProducts").val(null).trigger("change");
        $("#custOrderQty").val("");
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  //APPROVE PICKUP LOCATION FOR A DELIVERED PRODUCT
  function getSelectedCountss() {
    let selectedItems = $(".multiSelect option:selected")
      .map(function () {
        return $(this).val(); // Selected values collect karna
      })
      .get();

    return {
      count: selectedItems.length, // Selected items ka count
      items: selectedItems.join(", "), // Comma-separated list
    };
  }

  $("#saveDelPrPickupLocations").click(function () {
    var tbody = document.querySelector("#DeliveryProductVolumeList tbody");
    var nbRows = tbody.querySelectorAll("tr").length;

    var chosenVolumes = document.getElementsByName("chosenVolumes[]");
    var pickVolume = document.getElementsByName("pickedVolume[]");
    var storageRow = document.getElementsByName("currRow[]");
    var storageLine = document.getElementsByName("currLine[]");
    var storageShelf = document.getElementsByName("currShelf[]");

    var barcodeValue = document.getElementById(
      "pickupdeliverybarcodename"
    ).value;

    var selectedTexts = $(".select2 option:selected")
      .map(function () {
        return $(this).val();
      })
      .get();

    if (nbRows > 0) {
      var pickedVol = 0;
      var nbChecked = [];

      for (var i = 0; i < nbRows; i++) {
        if (chosenVolumes[i].checked) {
          pickedVol += parseFloat(pickVolume[i].value) || 0;
          nbChecked.push(i);
        }
      }

      let productVolume = parseFloat($("#pickupDelivery_prVolume").val()) || 0;

      if (pickedVol !== productVolume) {
        Swal.fire({
          title: "Warning!",
          text: `Picked volume should be exactly ${productVolume}.`,
          icon: "warning",
          confirmButtonText: "OK",
        });
        return false;
      }

      let qtyValue = parseInt($("#pickupDelivery_prQty").val()) || 0;
      let dropdown = $(".multiSelect");

      setTimeout(() => {
        let selectedData = getSelectedCountss();

        if (selectedData.count !== qtyValue) {
          Swal.fire({
            title: "Warning!",
            html: `<b>You can only select up to ${Math.min(
              pickedVol,
              qtyValue
            )} items.</b><br><br>
                         <b>Selected Items (${selectedData.count}):</b> ${
              selectedData.items
            }`,
            icon: "warning",
            confirmButtonText: "OK",
          }).then(() => {
            dropdown.val([]).trigger("change");
          });

          return false;
        }

        processUpdateRequests(
          qtyValue,
          selectedTexts,
          nbChecked,
          pickVolume,
          storageRow,
          storageLine,
          storageShelf
        );
      }, 10);
    } else {
      return false;
    }
  });

  function processUpdateRequests(
    qtyValue,
    selectedTexts,
    nbChecked,
    pickVolume,
    storageRow,
    storageLine,
    storageShelf
  ) {
    $.ajax({
      url: base_url + "delivery/updateInventory",
      type: "POST",
      dataType: "json",
      data: {
        outQty: $("#pickupDelivery_prQty").val(),
        productId: $("#pickupDelivery_prId").val(),
        deliveryId: $("#pickupDelivery_deliveryId").val(),
      },
      success: function (response) {
        $("#pickupTransfer_InventoryId").val(response);
      },
      error: function (xhr) {
        console.error("Error:", xhr.status, xhr.statusText);
      },
    });

    $.ajax({
      url: base_url + "delivery/updateProductLoading",
      type: "POST",
      dataType: "json",
      data: {
        productId: $("#pickupDelivery_prId").val(),
        deliveryId: $("#pickupDelivery_deliveryId").val(),
      },
      success: function () {
        console.log("Product loading updated successfully");
      },
      error: function (xhr) {
        console.error("Error:", xhr.status, xhr.statusText);
      },
    });

    $.ajax({
      url: base_url + "delivery/updateproductbarcode",
      type: "POST",
      dataType: "json",
      data: {
        productId: $("#pickupDelivery_prId").val(),
        deliveryId: $("#pickupDelivery_deliveryId").val(),
        pickbarcode: selectedTexts,
      },
      success: function (response) {
        console.log("Response:", response);
      },
      error: function (xhr) {
        console.error("AJAX Error:", xhr.responseText);
      },
    });

    nbChecked.forEach((i) => {
      $.ajax({
        url: base_url + "delivery/saveDeliveryPickup",
        type: "POST",
        dataType: "json",
        data: {
          inventory_id: $("#pickupDelivery_InventoryId").val(),
          delivery_id: $("#pickupDelivery_deliveryId").val(),
          out_occ: pickVolume[i] ? pickVolume[i].value : 0,
          product_id: $("#pickupDelivery_prId").val(),
          row_occ: storageRow[i] ? storageRow[i].value : "",
          line_occ: storageLine[i] ? storageLine[i].value : "",
          shelf_occ: storageShelf[i] ? storageShelf[i].value : "",
        },
        success: function () {
          var items = parseInt($("#DelSavedItems").val());
          $("#DelSavedItems").val(items + 1);
        },
        error: function (xhr) {
          alert("Error - " + xhr.status + ": " + xhr.statusText);
        },
      });
    });

    Swal.fire({
      title: "Success!",
      text: "Picked volume saved successfully!",
      icon: "success",
      confirmButtonText: "OK",
      allowEscapeKey: false,
      allowEnterKey: false,
      allowOutsideClick: false,
    });

    $("#prVolumeLocationsModal").modal("hide");
    setTimeout(() => location.reload(), 1000);
  }

  //DELIVERY PACKING -- SET PRODUCT AS PACKED
  $("#deliverPackProductList").on("click", ".pr_deliv_pack", function () {
    var row = $(this).closest("tr");
    var indice = $(this).closest("tr").index();
    var pr = "#packagingPrId" + (indice + 1);
    var deliv = "#packagingDelivId" + (indice + 1);
    var productId = $(pr).val();
    var deliveryId = $(deliv).val();
    job = confirm(ALERT_REMOVE_ROW);
    if (job != true) {
      //cancel the action of setting product as packed
      return false;
    } else {
      //set the product as packed
      $.ajax({
        data: {
          productId: productId,
          deliveryId: deliveryId,
        },
        type: "POST",
        dataType: "json",
        url: base_url + "delivery/approveProductPack",
        success: function (result) {
          if (result) {
            Swal.fire({
              title: PACKING_STATUS,
              text: ALERT_PRODUCT_PACKED_SUCCESS,
              icon: "success",
              button: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });
            window.location.href = base_url + "customers/deliveries";
          } else {
            Swal.fire({
              title: PACKING_STATUS,
              text: ALERT_PRODUCT_PACKED_FAILURE,
              icon: "error",
              button: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });
          }
        },
        error: function (xhr, status, error) {
          var errorMessage = xhr.status + ": " + xhr.statusText;
          alert("Error - " + errorMessage);
        },
      });
    }
  });

  //Generate Barcode Example  /* General Settings Page */
  $("#barcodeSetting_generate").click(function () {
    var barcodeType = $("#productBarcodeType").val();
    var barcodeNumber = $("#testBarcodeNumber").val();

    //Check the inputs
    if (barcodeType == "" || barcodeNumber == "" || barcodeNumber == 0) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    //Call the function that will generate the barcode
    $.ajax({
      data: {
        barcodeType: barcodeType,
        barcodeNumber: barcodeNumber,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "GeneralSettings/generateBarcodeExample",
      success: function (result) {
        $("#testBarcodeGenerated").html(result);
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // DISPLAY SHIPPING ADDRESS OF A SELECTED CUSTOMER -- BARCODING PACKAGE PAGE
  $("#packageBarcode_customers").change(function () {
    var custId = $(this).val();
    $("#packageBarcode_clientShipAdr").val("");

    if (custId === "") {
      $("#barcodingPackageDiv").addClass("disabled-bloc disabled-div");
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return;
    } else {
      $("#barcodingPackageDiv").removeClass("disabled-bloc disabled-div");
    }

    $.ajax({
      url: base_url + "customer/getClientShippingAddress",
      type: "POST",
      dataType: "json",
      data: { custId: custId },
      success: function (response) {
        console.log("Response:", response);

        var $select = $("#packageBarcode_Products");
        $select.empty();
        $select.append('<option value="">Select Product</option>');

        if (Array.isArray(response) && response.length > 0) {
          $.each(response, function (index, product) {
            var productName = product.product_name || "NA";
            var productBarcode = product.product_barcode || "NA";

            var option = `<option value="${product.product_id}">
              ${productName} (${productBarcode})
            </option>`;
            $select.append(option);
          });
          $select.trigger("change");
        } else {
          Swal.fire({
            title: ALERT_alert,
            text: "No product available.",
            icon: "warning",
            confirmButtonText: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error -", xhr.status, xhr.statusText);
        Swal.fire(
          "Error",
          "Something went wrong while fetching products.",
          "error"
        );
      },
    });
  });

  // ADD PRODUCT TO PACKAGE LIST -- BARCODING PACKAGE PAGE
  $("#packageBarcode_addProduct").click(function () {
    var prId = $("#packageBarcode_Products").val();
    var qty = $("#packageBarcode_PrQty").val();

    //Check the inputs
    if (prId == "" || qty == "" || qty == 0) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Check tha phone &  mobile value is not negative
    if (qty < 0) {
      Swal.fire({
        title: "Warning!",
        text: ALERT_NEGATIVE_VALUE,
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });

      $("#packageBarcode_PrQty").val("");

      return false;
    }

    // this is to check if the selected product is already exist in the table or not
    var item = document.getElementsByName("packBarPrId[]");
    var tbody = document.querySelector("#packageBarcode_productList tbody");
    var nbRows = tbody.querySelectorAll("tr").length;
    var itemExist = false;
    for (i = 0; i < nbRows; i++) {
      if (item[i].value == prId) {
        itemExist = true;

        Swal.fire({
          title: ALERT_alert,
          text: ALERT_ITEM_EXIST,
          icon: "warning",
          button: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
        //clear fields
        $("#packageBarcode_Products").val(null).trigger("change");
        $("#packageBarcode_PrQty").val("");
        return false;
      }
    }

    //Add the product
    $.ajax({
      data: {
        prId: prId,
        qty: qty,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "product/addProductToPackageList",
      success: function (result) {
        $("#packageBarcode_productList tbody").append(result);
        // Enable the save transfer button
        $("#packageBarcode_generateBarcode").prop("disabled", false);
        //clear fields
        $("#packageBarcode_Products").val(null).trigger("change");
        $("#packageBarcode_PrQty").val("");
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE WAREHOUSE INFORMATIONS
  $("#updateWarehouseInfos").click(function () {
    var warehouseName = $("#warehouseName").val();
    var warehouseAddress = $("#warehouseAddress").val();
    var warehouseCity = $("#warehouseCity").val();
    var warehouseCountry = $("#warehouseCountry").val();
    var warehouseManager = $("#warehouseManager").val();
    var warehousePhone = $("#warehousePhone").val();
    var warehouseMobile = $("#warehouseMobile").val();

    //Check the inputs
    if (
      warehouseName == "" ||
      warehouseAddress == "" ||
      warehouseCity == "" ||
      warehouseCountry == "" ||
      warehouseManager == "" ||
      warehousePhone == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update Warehouse Information
    $.ajax({
      data: {
        warehouseName: warehouseName,
        warehouseAddress: warehouseAddress,
        warehouseCity: warehouseCity,
        warehouseCountry: warehouseCountry,
        warehouseManager: warehouseManager,
        warehousePhone: warehousePhone,
        warehouseMobile: warehouseMobile,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "warehouse/updateWarehouseInformation",
      success: function (result) {
        if (result) {
          $("#warehouseUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#warehouseUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE WAREHOUSE SETTINGS
  $("#updateWarehouseSettings").click(function () {
    var warhLength = $("#warehouseLength").val();
    var warhWidth = $("#warehouseWidth").val();
    var warhHeight = $("#warehouseHeigth").val();
    var storageZoneLength = $("#storageLength").val();
    var storageZoneWidth = $("#storageWidth").val();
    var storageZoneHeight = $("#storageHeigth").val();
    var officeArea = $("#officeSpace").val();
    var restroomArea = $("#restroomSpace").val();
    var otherArea = $("#otherSpace").val();
    var stockType = $("#stockType").val();
    var storageCost = $("#storageCostRate").val();

    //Check the inputs
    if (
      parseFloat(warhLength) == 0 ||
      parseFloat(warhWidth) == 0 ||
      parseFloat(warhHeight) == 0 ||
      parseFloat(storageZoneLength) == 0 ||
      parseFloat(storageZoneWidth) == 0 ||
      parseFloat(storageZoneHeight) == 0 ||
      parseFloat(officeArea) == 0 ||
      parseFloat(restroomArea) == 0 ||
      otherArea == "" ||
      stockType == "" ||
      parseFloat(storageCost) == 0
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update Warehouse Settings
    $.ajax({
      data: {
        warhLength: warhLength,
        warhWidth: warhWidth,
        warhHeight: warhHeight,
        storageZoneLength: storageZoneLength,
        storageZoneWidth: storageZoneWidth,
        storageZoneHeight: storageZoneHeight,
        officeArea: officeArea,
        restroomArea: restroomArea,
        otherArea: otherArea,
        stockType: stockType,
        storageCost: storageCost,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "warehouse/updateWarehouseSettings",
      success: function (result) {
        if (result) {
          $("#warehSettingsUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#warehSettingsUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE STORAGE SETTINGS
  $("#updateStorageSettings").click(function () {
    var rackHeight = $("#rackHeight").val();
    var rackLength = $("#rackLength").val();
    var rackWidth = $("#rackWidth").val();
    var shelfHeight = $("#shelfHeight").val();
    var aisleWidth = $("#aisleWidth").val();
    var rackingSystem = $("#rackingSystem").val();
    var inventorySystem = $("#inventorySystem").val();
    var storageSystem = $("#storageSystem").val();

    //Check the inputs
    if (
      parseFloat(rackHeight) == 0 ||
      parseFloat(rackLength) == 0 ||
      parseFloat(rackWidth) == 0 ||
      parseFloat(shelfHeight) == 0 ||
      parseFloat(aisleWidth) == 0 ||
      rackingSystem == "" ||
      inventorySystem == "" ||
      storageSystem == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update Stoarge Information
    $.ajax({
      data: {
        rackHeight: rackHeight,
        rackLength: rackLength,
        rackWidth: rackWidth,
        shelfHeight: shelfHeight,
        aisleWidth: aisleWidth,
        rackingSystem: rackingSystem,
        inventorySystem: inventorySystem,
        storageSystem: storageSystem,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "warehouse/updateStorageSettings",
      success: function (result) {
        if (result) {
          $("#storageSettingsUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#storageSettingsUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE INVENTORY SETTINGS
  $("#updateInventorySettings").click(function () {
    var inventoryTechnique = $("#inventoryTechnique").val();
    var pickPackMethod = $("#pickPackMethod").val();
    var aisleLabellingFormat = $("#aisleLabellingFormat").val();
    var bayLabellingFormat = $("#bayLabellingFormat").val();
    var shelfLabellingFormat = $("#shelfLabellingFormat").val();
    var binLabellingFormat = $("#binLabellingFormat").val();

    //Check the inputs
    if (
      inventoryTechnique == "" ||
      pickPackMethod == "" ||
      aisleLabellingFormat == "" ||
      bayLabellingFormat == "" ||
      shelfLabellingFormat == "" ||
      binLabellingFormat == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update Inventory Information
    $.ajax({
      data: {
        inventoryTechnique: inventoryTechnique,
        pickPackMethod: pickPackMethod,
        aisleLabellingFormat: aisleLabellingFormat,
        bayLabellingFormat: bayLabellingFormat,
        shelfLabellingFormat: shelfLabellingFormat,
        binLabellingFormat: binLabellingFormat,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "warehouse/updateInventorySettings",
      success: function (result) {
        if (result) {
          $("#inventorySettingsUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#inventorySettingsUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE EOQ SETTINGS
  $("#updateEOQSettings").click(function () {
    var eoqStorageCosts = $("#eoqStorageCosts").val();
    var orderingCosts = $("#orderingCosts").val();

    //Check the inputs
    if (eoqStorageCosts == "" || orderingCosts == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update EOQ Information
    $.ajax({
      data: {
        eoqStorageCosts: eoqStorageCosts,
        orderingCosts: orderingCosts,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "warehouse/updateEOQSettings",
      success: function (result) {
        if (result) {
          $("#eoqSettingsUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#eoqSettingsUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE COMPANY INFOS
  $("#updateCompanyInfos").click(function () {
    var form_route = $("#form_route").val();
    var companyFullName = $("#companyFullName").val();
    var companyShortName = $("#companyShortName").val();
    var companyEmail = $("#companyEmail").val();
    var companyPhone = $("#companyPhone").val();
    var companyShippingAddress = $("#companyShippingAddress").val();
    var companyBillingAddress = $("#companyBillingAddress").val();
    var companyTaxNumber = $("#companyTaxNumber").val();
    var companyRegisterNumber = $("#companyRegisterNumber").val();
    var companyCountry = $("#companyCountry").val();
    var companyCity = $("#companyCity").val();

    //Check the inputs
    if (
      companyFullName == "" ||
      companyShortName == "" ||
      companyEmail == "" ||
      companyPhone == "" ||
      companyShippingAddress == "" ||
      companyBillingAddress == "" ||
      companyTaxNumber == "" ||
      companyRegisterNumber == "" ||
      companyCountry == "" ||
      companyCity == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update EOQ Information
    $.ajax({
      data: {
        companyFullName: companyFullName,
        companyShortName: companyShortName,
        companyEmail: companyEmail,
        companyPhone: companyPhone,
        companyShippingAddress: companyShippingAddress,
        companyBillingAddress: companyBillingAddress,
        companyTaxNumber: companyTaxNumber,
        companyRegisterNumber: companyRegisterNumber,
        companyCountry: companyCountry,
        companyCity: companyCity,
      },
      type: "POST",
      dataType: "json",
      url: form_route,
      success: function (result) {
        if (result) {
          $("#companyUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#companyUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE APPLICATION SETTINGS
  $("#updateApplicationSettings").click(function () {
    var applicationLongName = $("#applicationLongName").val();
    var applicationShortName = $("#applicationShortName").val();
    var captchaStatus = $("#googleCaptchaCheckStatus").val();
    var siteKey = $("#siteKey").val();
    var secretKey = $("#secretKey").val();

    //Check the inputs
    if (applicationLongName == "" || applicationShortName == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update Database Fields
    $.ajax({
      data: {
        applicationLongName: applicationLongName,
        applicationShortName: applicationShortName,
        applicationLogo: $("#encryptedLogo").val(),
        applicationFavicon: $("#encryptedFavicon").val(),
        captchaStatus: captchaStatus,
        siteKey: siteKey,
        secretKey: secretKey,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "GeneralSettings/updateApplicationSettings",
      success: function (result) {
        if (result) {
          $("#applicationUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#applicationUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE LOCAL SETTINGS
  $("#updateLocalSettings").click(function () {
    var defaultLanguage = $("#defaultLanguage").val();
    var default_timezone = $("#default_timezone").val();
    var firstDayOfWeek = $("#firstDayOfWeek").val();
    var autorizeMultiLanguages = 0;
    if ($("#autorizeMultiLanguages").is(":checked")) {
      autorizeMultiLanguages = 1;
    } else {
      autorizeMultiLanguages = 0;
    }
    //var autorizeMultiLanguages = $("#autorizeMultiLanguages").val();
    var defaultDateFormat = $("#defaultDateFormat").val();
    var defaultTimeFormat = $("#defaultTimeFormat").val();
    var defaultCurrency = $("#defaultCurrency").val();
    var currencyDecimalDigits = $("#currencyDecimalDigits").val();
    var useThousandSeparator = 0;
    var thousandSeparator = 2;
    if ($("#useThousandSeparator").is(":checked")) {
      useThousandSeparator = 1;
      thousandSeparator = $("#thousandSeparator").val();
    } else {
      useThousandSeparator = 0;
      thousandSeparator = 2;
    }

    //Check the inputs
    if (
      defaultLanguage == "" ||
      default_timezone == "" ||
      firstDayOfWeek == "" ||
      defaultDateFormat == "" ||
      defaultTimeFormat == "" ||
      defaultCurrency == "" ||
      currencyDecimalDigits == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update LOcal Settings Information
    $.ajax({
      data: {
        defaultLanguage: defaultLanguage,
        default_timezone: default_timezone,
        firstDayOfWeek: firstDayOfWeek,
        autorizeMultiLanguages: autorizeMultiLanguages,
        defaultDateFormat: defaultDateFormat,
        defaultTimeFormat: defaultTimeFormat,
        defaultCurrency: defaultCurrency,
        currencyDecimalDigits: currencyDecimalDigits,
        useThousandSeparator: useThousandSeparator,
        thousandSeparator: thousandSeparator,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "generalSettings/updateLocalSettings",
      success: function (result) {
        if (result) {
          $("#localSettingsUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#localSettingsUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE LOGIN SETTINGS
  $("#updateLoginSettings").click(function () {
    var sessionTimeout = $("#sessionTimeout").val();
    var loginAttemps = $("#loginAttemps").val();
    var accountLockTime = $("#accountLockTime").val();

    //Check the inputs
    if (sessionTimeout == "" || loginAttemps == "" || accountLockTime == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update LOcal Settings Information
    $.ajax({
      data: {
        sessionTimeout: sessionTimeout,
        loginAttemps: loginAttemps,
        accountLockTime: accountLockTime,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "generalSettings/updateLoginSettings",
      success: function (result) {
        if (result) {
          $("#loginSettingsUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#loginSettingsUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE EMAIL SETTINGS
  $("#updateMailSettings").click(function () {
    var emailSendingMethod = $("#emailSendingMethod").val();
    var senderName = $("#senderName").val();
    var senderEmail = $("#senderEmail").val();
    var mailServer = $("#mailServer").val();
    var mailPort = $("#mailPort").val();
    var mailPassword = $("#mailPassword").val();
    var mailRetypePassword = $("#mailRetypePassword").val();

    //Check the inputs
    if (
      emailSendingMethod == "" ||
      senderName == "" ||
      senderEmail == "" ||
      mailPassword == "" ||
      mailRetypePassword == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    //Check server and port
    if (
      (emailSendingMethod == "smtp" && mailServer == "") ||
      (emailSendingMethod == "smtp" && mailPort == "") ||
      (emailSendingMethod == "smtp" && mailPort == "0")
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_SMTP_SETTINGS,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    //Check retype password
    if (mailPassword != mailRetypePassword) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_PASSWORD_RETYPE,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    if (emailSendingMethod == "phpmail") {
      mailServer == "NA";
      mailPort == 0;
    }

    //Update Email Settings Information
    $.ajax({
      data: {
        emailSendingMethod: emailSendingMethod,
        senderName: senderName,
        senderEmail: senderEmail,
        mailServer: mailServer,
        mailPort: mailPort,
        mailPassword: mailPassword,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "generalSettings/updateEmailSettings",
      success: function (result) {
        if (result) {
          $("#mailSettingsUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#mailSettingsUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE PRODUCT BARCODING SETTINGS
  $("#updateProductBarcodeSettings").click(function () {
    var productBarcodeTechnology = $("#productBarcodeTechnology").val();
    var productBarcodeType = $("#productBarcodeType").val();
    var paperSize = $("#paperSize").val();
    var paperOrientation = $("#paperOrientation").val();
    var marginTop = $("#marginTop").val();
    var marginBottom = $("#marginBottom").val();
    var marginLeft = $("#marginLeft").val();
    var marginRight = $("#marginRight").val();
    var barcodesPerRow = $("#barcodesPerRow").val();
    var barcodesPerCol = $("#barcodesPerCol").val();
    var barcodePadding = $("#barcodePadding").val();

    //Check the inputs
    if (
      productBarcodeTechnology == "" ||
      productBarcodeType == "" ||
      paperSize == "" ||
      paperOrientation == "" ||
      marginTop == "" ||
      marginBottom == "" ||
      marginLeft == "" ||
      marginRight == "" ||
      barcodesPerRow == "" ||
      barcodesPerCol == "" ||
      barcodePadding == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    //Update Barcode Settings Information
    $.ajax({
      data: {
        productBarcodeTechnology: productBarcodeTechnology,
        productBarcodeType: productBarcodeType,
        paperSize: paperSize,
        paperOrientation: paperOrientation,
        marginTop: marginTop,
        marginBottom: marginBottom,
        marginLeft: marginLeft,
        marginRight: marginRight,
        barcodesPerRow: barcodesPerRow,
        barcodesPerCol: barcodesPerCol,
        barcodePadding: barcodePadding,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "generalSettings/updateProductBarcodeSettings",
      success: function (result) {
        if (result) {
          $("#ProductBarcodeSettingsUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#ProductBarcodeSettingsUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // UPDATE PACKAGE BARCODE SETTINGS
  $("#updatePackageBarcodeSettings").click(function () {
    var packBarcodeTechnology = $("#packBarcodeTechnology").val();
    var packBarcodeType = $("#packBarcodeType").val();
    var packPaperSize = $("#packPaperSize").val();

    //Check the inputs
    if (
      packBarcodeTechnology == "" ||
      packBarcodeType == "" ||
      packPaperSize == ""
    ) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }

    //Update LOcal Settings Information
    $.ajax({
      data: {
        packBarcodeTechnology: packBarcodeTechnology,
        packBarcodeType: packBarcodeType,
        packPaperSize: packPaperSize,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "generalSettings/updatePackBarcodeSettings",
      success: function (result) {
        if (result) {
          $("#packageBarcodeSettingsUpdateResult").html(
            '<span class="text-success"><i class="fa fa-check-circle"></i> ' +
              result +
              "</span>"
          );
        } else {
          $("#packageBarcodeSettingsUpdateResult").html(
            '<span class="text-danger"><i class="fa fa-exclamation-triangle"></i> ' +
              ALERT_UPDATE_FAIL +
              "</span>"
          );
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // ADD NEW CURRENCY FROM GENERAL SETTINGS PAGE
  $("#newCurrency_save").click(function () {
    var currencySymbol = $("#newCurrency_symbol").val();
    var currencyCode = $("#newCurrency_code").val();
    var currencyName = $("#newCurrency_name").val();

    //Check the inputs
    if (currencySymbol == "" || currencyCode == "" || currencyName == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      $("#newCurrency_symbol").focus();
      return false;
    }

    //SAVE New UNit
    $.ajax({
      data: {
        currencySymbol: currencySymbol,
        currencyCode: currencyCode,
        currencyName: currencyName,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "generalSettings/saveNewCurrency",
      success: function (result) {
        alert(ALERT_CURRENCY_ADDED_SUCCESS);
        $("#addNewCurrencyModal").modal("hide");
        loadSelectOptions(
          "#defaultCurrency",
          "currencies",
          "id",
          "curr_symbol"
        );
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // CHECK IF MAIL() FUNCTION IS ENABLED
  $("#emailSendingMethod").change(function () {
    var emailMethod = $("#emailSendingMethod").val();
    //$("#packageBarcode_clientShipAdr").val("");

    //Check the inputs
    if (emailMethod == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      return false;
    }
    //Add the shipping address
    $.ajax({
      data: {
        emailMethod: emailMethod,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "generalSettings/checkMailFunction",
      success: function (result) {
        if (result == "enabled") {
          $("#mailServer").prop("disabled", true);
          $("#mailPort").prop("disabled", true);
          $("#mailPassword").prop("disabled", true);
          $("#mailRetypePassword").prop("disabled", true);
          $("#testSmtpServer").prop("disabled", true);
          $("#testMailMethod").html(
            '<div class="text-success"><i class="fa fa-check-circle"></i>' +
              ALERT_PHP_MAIL_ENABLED +
              "</div>"
          );
        } else if (result == "disabled") {
          $("#mailServer").prop("disabled", false);
          $("#mailPort").prop("disabled", false);
          $("#mailPassword").prop("disabled", false);
          $("#mailRetypePassword").prop("disabled", false);
          $("#testSmtpServer").prop("disabled", true);
          $("#testMailMethod").html(
            '<div class="text-danger"><i class="fa fa-exclamation-triangle"></i>' +
              ALERT_PHP_MAIL_DISABLED +
              "</div>"
          );
        } else {
          $("#mailServer").prop("disabled", false);
          $("#mailPort").prop("disabled", false);
          $("#mailPassword").prop("disabled", false);
          $("#mailRetypePassword").prop("disabled", false);
          $("#testSmtpServer").prop("disabled", false);
          $("#testMailMethod").html("");
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  // newcode
  // 07/04/2025
  $(".userTable").on("click", ".user_action", function () {
    var userId = $(this).closest("tr").find(".user_id_hidden").val();
    var job = confirm(ALERT_REMOVE_ROW);
    if (!job) return false;

    $.ajax({
      data: { userId: userId },
      type: "POST",
      dataType: "json",
      url: base_url + "user/activationAction",
      success: function (result) {
        window.location.href = base_url + "users/list";
      },
      error: function (xhr, status, error) {
        alert("Error - " + xhr.status + ": " + xhr.statusText);
      },
    });
  });

  //USER PERMISSION
  $(".task_action").on("click", function () {
    var taskId = $(this).attr("data-task-id");
    var user = "#tasks_userId" + taskId;
    var userId = $(user).val();
    // Perform AJAX request
    $.ajax({
      type: "POST",
      dataType: "json",
      url: base_url + "user/addUserPermission",
      data: {
        user_id: userId,
        task_id: taskId,
      },
      success: function (result) {
        toastr.success("", result);

        setTimeout(function () {
          location.reload();
        }, 1000);
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });

  /*** New Code 18-04-2024  -- Create New user Type in the page of New User Creation  **/
  // ADD NEW USER TYPE FROM USER CREATING PAGE
  $("#newUserTypeSave").click(function () {
    var newUserType = $("#newUserTypeName").val();
    var newUserTypeDescription = $("#newUserTypeDescription").val();

    //Check the inputs
    if (newUserType == "") {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_FIELD_EMPTY,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      $("#newUserTypeName").focus();
      return false;
    }

    //SAVE New User Type
    $.ajax({
      data: {
        newUserType: newUserType,
        newUserTypeDescription: newUserTypeDescription,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "user/saveNewUserType",
      success: function (result) {
        alert(ALERT_US_TYP_ADDED_SUCCESS);
        $("#addNewUserTypeModal").modal("hide");
        loadSelectOptions(
          "#new_user_user_type",
          "user_types",
          "id",
          "user_type"
        );
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  });
});

//ADJUST INVENTORY
function adjustInventory(indice) {
  /* Product Id */
  var productId = indice;
  /* Inventory Id */
  var invId = $("#inventoryList").val();
  job = confirm(ALERT_ADJUST_INVENTORY);
  if (job != true) {
    //cancel the action of adjusting the stock
    return false;
  } else {
    //adjust stock
    $.ajax({
      data: {
        productId: productId,
        invId: invId,
      },
      type: "POST",
      dataType: "json",
      url: base_url + "inventory/adjustInventory",
      success: function (result) {
        var htmlContent =
          ADJUST_INVENTORY_SUCCESS +
          '<br/><span class="text-danger small text-left"><b><i class="fa fa-exclamation-triangle"></i> ' +
          IMPORTANT_NOTE +
          "</b><br/>" +
          CHECK_REAL_STORAGE_POS +
          CHECK_REAL_STORAGE_STEPS;

        if (result == "done") {
          Swal.fire({
            title: ADJUST_INVENTORY,
            html: htmlContent,
            icon: "success",
            button: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          }).then((result) => {
            window.location.href = base_url + "inventory/physical-inventory";
          });
        } else {
          Swal.fire({
            title: ADJUST_INVENTORY,
            text: ADJUST_INVENTORY_FAILURE,
            icon: "warning",
            button: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          }).then((result) => {
            window.location.href = base_url + "inventory/physical-inventory";
          });
        }
      },
      error: function (xhr, status, error) {
        var errorMessage = xhr.status + ": " + xhr.statusText;
        alert("Error - " + errorMessage);
      },
    });
  }
}

//CALCULATE REMAINING VOLUME -- TRANSFER STORAGE LOCATIONS
function calculateRemainingVolume() {
  // Volume of the product subject to the current pickup
  var productVolume = $("#pickupTransfer_prVolume").val();
  // Volume of a each shelf containing the current product
  var shelfVolume = document.getElementsByName("shelfPrVolume[]");
  // Volume to be picked up from the shelf
  var pickedVolume = document.getElementsByName("pickedVolume[]");
  // Remaining Volume in the shelf
  var shelfRemainingVolume = document.getElementsByName("remainingVolume[]");
  // get the number of the rows of the table
  var tbody = document.querySelector("#transferProductVolumeList tbody");
  // get the checkbox
  var chks = document.getElementsByName("chosenVolumes[]");
  var nbRows = tbody.querySelectorAll("tr").length;
  var totalPickedVolume = 0;
  // check if the product volume is set
  if (productVolume == 0 || productVolume == "") {
    Swal.fire({
      title: ALERT_alert,
      text: ALERT_VOLUME_EMPTY,
      icon: "warning",
      button: "OK",
      allowEscapeKey: false,
      allowEnterKey: false,
      allowOutsideClick: false,
    });
    $("#pickupTransfer_prVolume").focus();
    return false;
  }
  for (i = 0; i < nbRows; i++) {
    var pickedVolumeElement;
    if (pickedVolume[i].value == "") {
      pickedVolumeElement = 0;
    } else {
      pickedVolumeElement = parseFloat(pickedVolume[i].value);
    }
    totalPickedVolume = totalPickedVolume + pickedVolumeElement;
    //check if the total of the volume entered still less or equal to the volume to be picked up
    if (totalPickedVolume > productVolume + 0.01) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_PICKED_VOLUME_OVER,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      pickedVolume[i].value = "";
      chks[i].checked = false;
      return false;
    } else {
      var remaingVolume = parseFloat(productVolume) - totalPickedVolume;
      var shRemVol =
        parseFloat(shelfVolume[i].value) - parseFloat(pickedVolume[i].value);
      shelfRemainingVolume[i].value = shRemVol.toFixed(2);

      //check if volume of the selected shelf can fit the volume entered
      if (parseFloat(shelfRemainingVolume[i].value) < 0) {
        //Volume picked up is greater than the shelf volume ==> ERROR

        Swal.fire({
          title: ALERT_alert,
          text: ALERT_PICKED_VOLUME_OVER_2,
          icon: "warning",
          button: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
        pickedVolume[i].value = "";
        shelfRemainingVolume[i].value = "";
        chks[i].checked = false;
        return false;
      } else {
        if (remaingVolume >= 0) {
          //Volume picked up is less than the shelf volume ==> OK
          $("#prRemainingVolume").val(remaingVolume.toFixed(2));
        } else {
          Swal.fire({
            title: ALERT_alert,
            text: ALERT_PICKED_VOLUME_OVER_3,
            icon: "warning",
            button: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
          pickedVolume[i].value = "";
          shelfRemainingVolume[i].value = "";
          chks[i].checked = false;
          return false;
        }
      }
      if (pickedVolume[i].value == "" || pickedVolume[i].value == 0) {
        chks[i].checked = false;
      } else {
        chks[i].checked = true;
      }
    }
  }
}

//DISPLAY STORAGE LOCATIONS OF A PRODUCT TO CHOOSE THE VOLUME TO BE PICKED -- DELIVERY --
function manageDeliveryVolumes(deliveryId, productId) {
  // GET DETAILS
  $.ajax({
    data: {
      deliveryId: deliveryId,
      productId: productId,
    },
    type: "POST",
    dataType: "json",
    url: base_url + "delivery/getproductDetailsFromDelivery",

    success: function (result) {
      $("#pickupDelivery_deliveryCode").val(result.deliveryCode);
      $("#pickupDelivery_deliveryDate").val(result.deliveryDate);
      $("#pickupDelivery_prId").val(productId);
      $("#pickupDelivery_prBarcode").val(result.productBarcode);
      $("#pickupDelivery_prName").val(result.productName);
      $("#pickupDelivery_prQty").val(result.qty);
      $("#pickupDelivery_prVolume").val(result.productVolume);
      $("#DeliveryProductVolumeList tbody").html(result.storagepos);
    },
    error: function (xhr, status, error) {
      var errorMessage = xhr.status + ": " + xhr.statusText;
      alert("Error - " + errorMessage);
    },
  });

  // GET LAST INVENTORY ID
  $.ajax({
    data: {},
    type: "POST",
    dataType: "json",
    url: base_url + "inventory/getLastInventoryId",

    success: function (result) {
      var lastInvId = parseFloat(result) + 1;
      $("#pickupDelivery_InventoryId").val(lastInvId);
    },
    error: function (xhr, status, error) {
      var errorMessage = xhr.status + ": " + xhr.statusText;
      alert("Error - " + errorMessage);
    },
  });
}

$(document).ready(function () {
  $(document).on("keydown", ".pickedvolume", function (e) {
    let $currentInput = $(this); // Get the currently focused input
    let currentValue = parseFloat($currentInput.val()) || 0; // Get the current value (default to 0 if empty)

    if (e.key === "ArrowUp") {
      console.log("Up arrow pressed. Current value:", currentValue);
      calculateDeliveryRemainingVolume();
    } else if (e.key === "ArrowDown") {
      console.log("Down arrow pressed. Current value:", currentValue);
      calculateDeliveryRemainingVolume();
    }
  });
});

//CALCULATE REMAINING VOLUME -- DELIVERY STORAGE LOCATIONS
function calculateDeliveryRemainingVolume() {
  // Volume of the product subject to the current pickup
  var productVolume = $("#pickupDelivery_prVolume").val();
  // Volume of a each shelf containing the current product
  var shelfVolume = document.getElementsByName("shelfPrVolume[]");
  // Volume to be picked up from the shelf
  var pickedVolume = document.getElementsByName("pickedVolume[]");
  // Remaining Volume in the shelf
  var shelfRemainingVolume = document.getElementsByName("remainingVolume[]");
  // get the number of the rows of the table
  var tbody = document.querySelector("#DeliveryProductVolumeList tbody");
  // get the checkbox
  var chks = document.getElementsByName("chosenVolumes[]");
  var nbRows = tbody.querySelectorAll("tr").length;
  var totalPickedVolume = 0;
  // check if the product volume is set
  if (productVolume == 0 || productVolume == "") {
    Swal.fire({
      title: ALERT_alert,
      text: ALERT_VOLUME_EMPTY,
      icon: "warning",
      button: "OK",
      allowEscapeKey: false,
      allowEnterKey: false,
      allowOutsideClick: false,
    });
    $("#pickupDelivery_prVolume").focus();
    return false;
  }

  for (i = 0; i < nbRows; i++) {
    var pickedVolumeElement;
    if (pickedVolume[i].value == "") {
      pickedVolumeElement = 0;
    } else {
      pickedVolumeElement = parseFloat(pickedVolume[i].value);
    }
    totalPickedVolume = totalPickedVolume + pickedVolumeElement;
    //check if the total of the volume entered still less or equal to the volume to be picked up
    if (totalPickedVolume > productVolume + 0.01) {
      Swal.fire({
        title: ALERT_alert,
        text: ALERT_PICKED_VOLUME_OVER,
        icon: "warning",
        button: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      pickedVolume[i].value = "";
      chks[i].checked = false;
      return false;
    } else {
      var remaingVolume = parseFloat(productVolume) - totalPickedVolume;
      var shRemVol =
        parseFloat(shelfVolume[i].value) - parseFloat(pickedVolume[i].value);
      shelfRemainingVolume[i].value = shRemVol.toFixed(2);
      //check if volume of the selected shelf can fit the volume entered
      if (parseFloat(shelfRemainingVolume[i].value) < 0) {
        //Volume picked up is greater than the shelf volume ==> ERROR

        Swal.fire({
          title: ALERT_alert,
          text: ALERT_PICKED_VOLUME_OVER_2,
          icon: "warning",
          button: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });
        pickedVolume[i].value = "";
        shelfRemainingVolume[i].value = "";
        chks[i].checked = false;
        return false;
      } else {
        if (remaingVolume >= 0) {
          //Volume picked up is less than the shelf volume ==> OK
          $("#DeliveryPrRemainingVolume").val(remaingVolume.toFixed(2));
        } else {
          Swal.fire({
            title: ALERT_alert,
            text: ALERT_PICKED_VOLUME_OVER_4,
            icon: "warning",
            button: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
          pickedVolume[i].value = "";
          shelfRemainingVolume[i].value = "";
          chks[i].checked = false;
          return false;
        }
      }
      if (pickedVolume[i].value == "" || pickedVolume[i].value == 0) {
        chks[i].checked = false;
      } else {
        chks[i].checked = true;
      }
    }
  }
}

// barcode counting manage code 04/03/2025 by nilesh
function calculateDeliveryRemainingbarcode(event) {
  var dropdown = event.target;
  var selectedValues = Array.from($(dropdown).val() || []); // Get selected values using Select2 method

  var pickedVolumeElement = document.getElementsByName("pickedVolume[]")[0];
  var pickedVolume = parseInt(pickedVolumeElement?.value) || 0; // Ensure it's a valid number

  if (selectedValues.length > pickedVolume) {
    Swal.fire({
      title: "Warning!",
      text: "You can only select up to " + pickedVolume + " items.",
      icon: "warning",
      confirmButtonText: "OK",
      allowEscapeKey: false,
      allowEnterKey: false,
      allowOutsideClick: false,
    });

    // Remove last selected option to maintain limit
    selectedValues.pop(); // Remove the last added item
    $(dropdown).val(selectedValues).trigger("change"); // Update Select2 dropdown
    return false;
  }

  // Update the hidden input field with selected values
  $("#pickupdeliverybarcodename").val(selectedValues.join(", "));

  // Call function to disable selected options in all dropdowns
  disableSelectedOptions();
}

// Function to disable selected values in other select dropdowns (Select2 Compatible)
function disableSelectedOptions() {
  var allDropdowns = $(".pickedbarcode");
  var selectedValues = new Set();

  // Collect all selected values from all dropdowns
  allDropdowns.each(function () {
    var values = $(this).val() || []; // Get selected values from Select2
    values.forEach((value) => selectedValues.add(value));
  });

  // Disable selected options in all dropdowns
  allDropdowns.each(function () {
    var $dropdown = $(this);

    $dropdown.find("option").each(function () {
      if (selectedValues.has($(this).val())) {
        $(this).prop("disabled", true); // Disable in original <select>
      } else {
        $(this).prop("disabled", false); // Enable if not selected
      }
    });

    // Refresh Select2 to apply changes
    $dropdown.trigger("change.select2");
  });
}

function getAllSelectedValues() {
  let selectedValues = [];
  $(".multiSelect").each(function () {
    $(this)
      .find("option:selected")
      .each(function () {
        selectedValues.push($(this).val());
      });
  });
  return selectedValues;
}

// Function to update available options in all dropdowns
function updateDropdownOptions() {
  let selectedValues = getAllSelectedValues();

  $(".multiSelect").each(function () {
    $(this)
      .find("option")
      .each(function () {
        let optionValue = $(this).val();
        if (selectedValues.includes(optionValue)) {
          $(this).prop("disabled", true);
        } else {
          $(this).prop("disabled", false);
        }
      });

    // Refresh Select2 to reflect disabled/enabled options
    $(this).select2();
  });
}

// ps code
// Event listener for selecting options
$(document).on("change", ".multiSelect", function () {
  updateDropdownOptions(); // Function ko call karna mat bhoolna

  let dropdown = $(this);
  let selectedValues = new Set(); // Unique selected values store karne ke liye

  // Sabhi dropdowns ke selected values collect karna
  $(".multiSelect").each(function () {
    let values = $(this).val() || [];
    values.forEach((value) => selectedValues.add(value)); // Unique values store karna
  });

  let qtyValue = parseInt($("#pickupDelivery_prQty").val()) || 0;
  let pickedVolumeElement = $(this).closest("tr").find(".pickedvolume");
  let pickedVolume = parseInt(pickedVolumeElement.val()) || 0; // Input value ko integer bana rahe hain

  setTimeout(() => {
    // Ensure Select2 UI updates first
    let selectedData = getSelectedCount(); // Function se selected values aur count milega

    // Agar selected items `qtyValue` se zyada ho gaye to alert show hoga
    if (selectedData.count > qtyValue) {
      Swal.fire({
        title: "Warning!",
        html: `<b>You can only select up to ${Math.min(
          pickedVolume,
          qtyValue
        )} items.</b><br><br>
                     <b>witempxla Selected Items (${selectedData.count}):</b> ${
          selectedData.items
        }`,
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      }).then(() => {
        // Reset dropdown agar limit exceed ho gayi
        $(dropdown).val([]).trigger("change"); // Saari selected values hatao
      });
      return false;
    }
  }, 10); // Ensure Select2 updates before counting

  let numberInput = $(this).closest(".field-group").find(".numberInput").val();
  let selectedCount = selectedValues.size;
  let errorMessage = $(this).closest(".field-group").find(".error-message");

  // Number validation
  if (isNaN(numberInput) || numberInput <= 0) {
    errorMessage.text("Please enter a valid number greater than 0.");
  } else if (selectedCount !== parseInt(numberInput, 10)) {
    errorMessage.text("You must select exactly " + numberInput + " options.");
  } else {
    errorMessage.text(""); // Clear error if valid
  }
});

// **Function jo selected items ka count aur list return karega**
function getSelectedCount() {
  let selectedItems = $(".multiSelect option:selected")
    .map(function () {
      return $(this).val(); // Selected values collect karna
    })
    .get();

  return {
    count: selectedItems.length, // Selected items ka count
    items: selectedItems.join(", "), // Comma-separated list
  };
}

//FUNCTION TO PRINT A SPECIFIC CONTENT
function printPackingList() {
  $("#noPrintPackingList").hide();
  $(".export-btn").hide();
  window.print();
  $("#noPrintPackingList").show();
}

function convertSvgToImage() {
  document.querySelectorAll("svg").forEach((svg) => {
    let img = new Image();
    let serializer = new XMLSerializer();
    let svgStr = serializer.serializeToString(svg);
    let blob = new Blob([svgStr], { type: "image/svg+xml;charset=utf-8" });
    let url = URL.createObjectURL(blob);

    img.src = url;
    img.classList.add("barcode-img");
    svg.replaceWith(img);
  });
}

function printPackageBarcode() {
  convertSvgToImage();

  var divContents = document.getElementById("packageBarcodesView").innerHTML;
  var a = window.open("", "", "height=500, width=500");

  a.document.write(`
        <html>
        <head>
            <title>Print Barcodes</title>
            <style>
                @media print {
                    .barcode-img { max-width: 100%; height: auto; }
                }
            </style>
        </head>
        <body>
            ${divContents}
            <script>
                window.onload = function() {
                    window.print();
                    window.close();
                };
            </script>
        </body>
        </html>
    `);

  a.document.close();
}

function convertSvgToImage1() {
  return new Promise((resolve) => {
    const svgs = document.querySelectorAll("svg");
    let imagesToLoad = svgs.length;
    
    if (imagesToLoad === 0) {
      resolve();
      return;
    }

    svgs.forEach((svg) => {
      const canvas = document.createElement('canvas');
      const ctx = canvas.getContext('2d');
      const data = (new XMLSerializer()).serializeToString(svg);
      const DOMURL = window.URL || window.webkitURL || window;
      
      const img = new Image();
      const svgBlob = new Blob([data], {type: 'image/svg+xml;charset=utf-8'});
      const url = DOMURL.createObjectURL(svgBlob);
      
      img.onload = function() {
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);
        
        const png = canvas.toDataURL('image/png');
        const pngImg = document.createElement('img');
        pngImg.src = png;
        pngImg.classList.add('barcode-img');
        svg.parentNode.replaceChild(pngImg, svg);
        
        DOMURL.revokeObjectURL(url);
        
        if (--imagesToLoad === 0) {
          resolve();
        }
      };
      
      img.onerror = function() {
        console.error('Error loading SVG');
        if (--imagesToLoad === 0) {
          resolve();
        }
      };
      
      img.src = url;
    });
  });
}
  
async function printProductQrCode() {
  await convertSvgToImage1(); // Wait for SVG conversion to complete
  
  var divContents = document.getElementById("productQRView").innerHTML;
  var printWindow = window.open("", "", "height=200, width=200");

  printWindow.document.write(`
    <html>
    <head>
        <title>Print QR Codes</title>
        <style>
            @media print {
                .barcode-img { 
                    max-width: 100%; 
                    height: auto;
                    page-break-inside: avoid; /* Prevent image splitting across pages */
                }
            }
            @page {
                margin: 10mm;
            }
        </style>
    </head>
    <body>
        ${divContents}
        <script>
            window.onload = function() {
                setTimeout(function() {
                    window.print();
                    window.close();
                }, 200); // Small delay to ensure images are rendered
            };
        </script>
    </body>
    </html>
  `);

  printWindow.document.close();
}

function printProductBarcodes() {
  convertSvgToImage(); // Convert SVG before printing

  var divContents = document.getElementById("productBarcodesView").innerHTML;
  var a = window.open("", "", "height=500, width=500");

  a.document.write(`
        <html>
        <head>
            <title>Print Barcodes</title>
            <style>
                @media print {
                    .barcode-img { max-width: 100%; height: auto; }
                }
            </style>
        </head>
        <body>
            ${divContents}
            <script>
                window.onload = function() {
                    window.print();
                    window.close();
                };
            </script>
        </body>
        </html>
    `);

  a.document.close();
}

// Custom Sidebar JS
jQuery(function ($) {
  // Dropdown menu
  $(".sidebar-dropdown > a").click(function () {
    $(".sidebar-submenu").slideUp(200);
    if ($(this).parent().hasClass("active")) {
      $(".sidebar-dropdown").removeClass("active");
      $(this).parent().removeClass("active");
    } else {
      $(".sidebar-dropdown").removeClass("active");
      $(this).next(".sidebar-submenu").slideDown(200);
      $(this).parent().addClass("active");
    }
  });

  //toggle sidebar
  $("#toggle-sidebar").click(function () {
    $(".page-wrapper").toggleClass("toggled");
  });

  // Pin sidebar on click
  $("#pin-sidebar").click(function () {
    if ($(".page-wrapper").hasClass("pinned")) {
      // unpin sidebar when hovered
      $(".page-wrapper").removeClass("pinned");
      $("#sidebar").unbind("hover");
    } else {
      $(".page-wrapper").addClass("pinned");
      $("#sidebar").hover(
        function () {
          // console.log("mouseenter");
          $(".page-wrapper").addClass("sidebar-hovered");
        },
        function () {
          // console.log("mouseout");
          $(".page-wrapper").removeClass("sidebar-hovered");
        }
      );
    }
  });

  // Pinned sidebar
  $(function () {
    $(".page-wrapper").hasClass("pinned");
    $("#sidebar").hover(
      function () {
        // console.log("mouseenter");
        $(".page-wrapper").addClass("sidebar-hovered");
      },
      function () {
        // console.log("mouseout");
        $(".page-wrapper").removeClass("sidebar-hovered");
      }
    );
  });

  // Toggle sidebar overlay
  $("#overlay").click(function () {
    $(".page-wrapper").toggleClass("toggled");
  });

  // Added by Srinu
  $(function () {
    // When the window is resized,
    $(window).resize(function () {
      // When the width and height meet your specific requirements or lower
      if ($(window).width() <= 768) {
        $(".page-wrapper").removeClass("pinned");
      }
    });
    // When the window is resized,
    $(window).resize(function () {
      // When the width and height meet your specific requirements or lower
      if ($(window).width() >= 768) {
        $(".page-wrapper").removeClass("toggled");
      }
    });
  });
});

$("body").on("change", "#nw_warehousePhone, #nw_warehouseMobile", function () {
  var phone = $("#nw_warehousePhone").val();
  var mobile = $("#nw_warehouseMobile").val();

  //Check tha phone &  mobile value is not negative
  if (phone < 0 || mobile < 0) {
    Swal.fire({
      title: "Warning!",
      text: ALERT_NEGATIVE_VALUE,
      icon: "warning",
      confirmButtonText: "OK",
      allowEscapeKey: false,
      allowEnterKey: false,
      allowOutsideClick: false,
    });

    if (phone < 0) {
      $("#nw_warehousePhone").val("");
    }
    if (mobile < 0) {
      $("#nw_warehouseMobile").val("");
    }

    return false;
  }
});

$("body").on(
  "change",
  "#nw_warehouseLength, #nw_warehouseWidth, #nw_warehouseHeigth",
  function () {
    var length = $("#nw_warehouseLength").val();
    var width = $("#nw_warehouseWidth").val();
    var height = $("#nw_warehouseHeigth").val();

    var st_length = $("#nw_storageLength").val();
    var st_width = $("#nw_storageWidth").val();
    var st_height = $("#nw_storageHeigth").val();

    var off_space = $("#nw_officeSpace").val();
    var room_space = $("#nw_restroomSpace").val();
    var other_space = $("#nw_otherSpace").val();

    var rack_height = $("#nw_rackHeight").val();
    var rack_length = $("#nw_rackLength").val();
    var rack_width = $("#nw_rackWidth").val();
    var shelf_height = $("#nw_shelfHeight").val();
    var aisle_width = $("#nw_aisleWidth").val();

    //Check the phone &  mobile value is not negative
    if (length < 0 || width < 0 || height < 0) {
      Swal.fire({
        title: "Warning!",
        text: ALERT_NEGATIVE_VALUE,
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });

      if (length < 0) {
        $("#nw_warehouseLength").val("");
      }
      if (width < 0) {
        $("#nw_warehouseWidth").val("");
      }
      if (height < 0) {
        $("#nw_warehouseHeigth").val("");
      }

      return false;
    }

    if (st_length < 0 || st_width < 0 || st_height < 0) {
      Swal.fire({
        title: "Warning!",
        text: ALERT_NEGATIVE_VALUE,
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });

      if (st_length < 0) {
        $("#nw_storageLength").val("");
      }
      if (st_width < 0) {
        $("#nw_storageWidth").val("");
      }
      if (st_height < 0) {
        $("#nw_storageHeigth").val("");
      }

      return false;
    }

    if (off_space < 0 || nw_officeSpace < 0 || room_space < 0) {
      Swal.fire({
        title: "Warning!",
        text: ALERT_NEGATIVE_VALUE,
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });

      if (off_space < 0) {
        $("#nw_restroomSpace").val("");
      }
      if (nw_officeSpace < 0) {
        $("#other_space").val("");
      }
      if (room_space < 0) {
        $("#nw_otherSpace").val("");
      }

      return false;
    }

    if (
      rack_height < 0 ||
      nw_rackHeight < 0 ||
      rack_length < 0 ||
      nw_rackLength < 0 ||
      rack_width < 0
    ) {
      Swal.fire({
        title: "Warning!",
        text: ALERT_NEGATIVE_VALUE,
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });

      if (rack_height < 0) {
        $("#nw_rackWidth").val("");
      }
      if (nw_rackHeight < 0) {
        $("#shelf_height").val("");
      }
      if (rack_length < 0) {
        $("#nw_shelfHeight").val("");
      }
      if (nw_rackLength < 0) {
        $("#aisle_width").val("");
      }
      if (rack_width < 0) {
        $("#nw_aisleWidth").val("");
      }

      return false;
    }
  }
);

$(document).ready(function () {
  $("#togglePassword").click(function () {
    const passwordField = $("#password");
    const fieldType =
      passwordField.attr("type") === "password" ? "text" : "password";

    passwordField.attr("type", fieldType);

    $(this).toggleClass("fa-eye fa-eye-slash"); // Ensure consistent styling
  });

  $("#toggleReTypePassword").click(function () {
    const newPasswordField = $("#newPassword");
    const newfieldType =
      newPasswordField.attr("type") === "password" ? "text" : "password";

    newPasswordField.attr("type", newfieldType);

    $(this).toggleClass("fa-eye fa-eye-slash"); // Ensure consistent styling
  });
});

$("body").on(
  "change",
  "#marginTop, #marginBottom, #marginLeft, #marginRight, #barcodesPerRow, #barcodesPerCol, #barcodePadding",
  function () {
    var marginTop = $("#marginTop").val();
    var marginBottom = $("#marginBottom").val();
    var marginLeft = $("#marginLeft").val();
    var marginRight = $("#marginRight").val();
    var barcodesPerRow = $("#barcodesPerRow").val();
    var barcodesPerCol = $("#barcodesPerCol").val();
    var barcodePadding = $("#barcodePadding").val();

    //Check tha phone &  mobile value is not negative
    if (
      marginTop < 0 ||
      marginBottom < 0 ||
      marginLeft < 0 ||
      marginRight < 0 ||
      barcodesPerRow < 0 ||
      barcodesPerCol < 0 ||
      barcodePadding < 0
    ) {
      Swal.fire({
        title: "Warning!",
        text: ALERT_NEGATIVE_VALUE,
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });

      if (marginTop < 0) {
        $("#marginTop").val("");
      }
      if (marginBottom < 0) {
        $("#marginBottom").val("");
      }
      if (marginLeft < 0) {
        $("#marginLeft").val("");
      }
      if (marginRight < 0) {
        $("#marginRight").val("");
      }
      if (barcodesPerRow < 0) {
        $("#barcodesPerRow").val("");
      }
      if (barcodesPerCol < 0) {
        $("#barcodesPerCol").val("");
      }
      if (barcodePadding < 0) {
        $("#barcodePadding").val("");
      }

      return false;
    }
  }
);

$(document).ready(function () {
 
			$('#edit_user_warehouse').select2({
				placeholder: SELECT_WAREHOUSE,
				allowClear: true
			});
	 
  $("#togglePassword1").click(function () {
    const passwordField1 = $("#newuser_password1");    
    const fieldType1 = passwordField1.attr("type") === "password" ? "text" : "password";
    passwordField1.attr("type", fieldType1);
 
    $(this).toggleClass("fa-eye fa-eye-slash"); // Ensure consistent styling
  });

  $("#toggleReTypePassword1").click(function () {
    const newPasswordField1 = $("#newuser_password2");
    const newfieldType1 = newPasswordField1.attr("type") === "password" ? "text" : "password";
    newPasswordField1.attr("type", newfieldType1);
  
    $(this).toggleClass("fa-eye fa-eye-slash"); // Ensure consistent styling
  });

  // user edit page
 
   $("#togglePassword2").click(function () {
    const passwordField2 = $("#edituser_password1"); 
    const fieldType2 = passwordField2.attr("type") === "password" ? "text" : "password";
    passwordField2.attr("type", fieldType2);

    $(this).toggleClass("fa-eye fa-eye-slash"); // Ensure consistent styling
  });

  $("#toggleReTypePassword2").click(function () {
     
    const newPasswordField2 = $("#edituser_password2");
    const newfieldType2 = newPasswordField2.attr("type") === "password" ? "text" : "password";

    newPasswordField2.attr("type", newfieldType2);

    $(this).toggleClass("fa-eye fa-eye-slash"); // Ensure consistent styling
  });

});

$("#addStockLocationsButton").click(function () {
  $(this).attr("data-id", "0");
  $("#saveProductStock").attr("type", "submit");
});

$("#saveProductStock").click(function () {
  var checkAttr = $("#addStockLocationsButton").attr("data-id");
  console.log(checkAttr);

  if (checkAttr == 1) {
    Swal.fire({
      title: ALERT_alert,
      text: ALERT_STORAGE_DETAILS,
      icon: "warning",
      button: "OK",
      allowEscapeKey: false,
      allowEnterKey: false,
      allowOutsideClick: false,
    });
    $("#addStockLocationsButton").focus();
    return false;
  }
});

// 11/03/2025

$("#addStockLocationsTablenew").click(function () {
  $(this).attr("data-id", "0");
  $("#saveProductStock").attr("type", "submit");
});

$(document).ready(function () {
  $("#saveProductStocknew").click(function (event) {
    event.preventDefault();
    alert("ok");
    var insertedId = $("#insertedId").val();
    var checkAttr = $("#addStockLocationsTablenew").attr("data-id");

    var formData = new FormData($("#stockAddForm")[0]);
    formData.append("insertedId", insertedId);

    $.ajax({
      url: $("#stockAddForm").attr("action"),
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      beforeSend: function () {
        $("#saveProductStocknew").prop("disabled", true).text("Saving...");
      },
      success: function (response) {
        $("#saveProductStocknew").prop("disabled", false).text("Save Stock");

        if (response.success) {
          Swal.fire({
            title: "Success!",
            text: response.message,
            icon: "success",
            confirmButtonText: "OK",
          });

          setTimeout(function () {
            location.reload(); // 2 second ke baad page reload hoga
          }, 2000);

          $("#stockAddForm")[0].reset();
        } else {
          Swal.fire({
            title: "Error!",
            text: response.message,
            icon: "error",
            confirmButtonText: "OK",
          });
        }
      },
      error: function (xhr, status, error) {
        $("#saveProductStocknew").prop("disabled", false).text("Save Stock");
        Swal.fire({
          title: "Error!",
          text: "Something went wrong! Please try again.",
          icon: "error",
          confirmButtonText: "OK",
        });
      },
    });
  });
});

function subcategoryselect(category_id) {
  if (category_id) {
    $.ajax({
      url: base_url + "product/subCategoryFetch",
      type: "POST",
      data: { category_id: category_id },
      dataType: "json",
      success: function (response) {
        if (response.status === "success" && response.data.length > 0) {
          var options = '<option value="">Select Subcategory</option>';
          $.each(response.data, function (index, subcategory) {
            options +=
              '<option value="' +
              subcategory.sub_category_id +
              '">' +
              subcategory.sub_category_name +
              "</option>";
          });

          $("#category_id_append_data").val(category_id);
          $("#productSubCategory").html(options);
          $(".subcategories_div").show();
        } else {
          $("#productSubCategory").html(
            '<option value="">No Data Available</option>'
          );
          $(".subcategories_div").show();
          $("#category_id_append_data").val(category_id);
        }
      },
      error: function () {
        alert("Ajax request failed! Please try again.");
      },
    });
  } else {
    $("#category_id_append_data").val(category_id);
    $(".subcategories_div").hide();
    $("#productSubCategory").html(
      '<option value="">Select Subcategory</option>'
    );
  }
}

$(document).ready(function () {
  // new code add 21/03/2025

  $("body").on("click", ".user-role-btn", function () {
    var userId = $(this).data("id");
    window.location.href = base_url + "users/roles?users_id_roles=" + userId;
  });

  // 21/03/2025

  $("#productCategory, .productCategory").on("change", function () {
    var category_id = $(this).val();

    if (category_id) {
      $.ajax({
        url: base_url + "product/subCategoryFetch",
        type: "POST",
        data: { category_id: category_id },
        dataType: "json",
        success: function (response) {
          if (response.status === "success" && response.data.length > 0) {
            var options = '<option value="">Select Subcategory</option>';
            $.each(response.data, function (index, subcategory) {
              options +=
                '<option value="' +
                subcategory.sub_category_id +
                '">' +
                subcategory.sub_category_name +
                "</option>";
            });

            $("#category_id_append_data").val(category_id);
            $("#productSubCategory").html(options);
            $(".subcategories_div").show();
          } else {
            $("#productSubCategory").html(
              '<option value="">No Data Available</option>'
            );
            $(".subcategories_div").show();
            $("#category_id_append_data").val(category_id);
          }
        },
        error: function () {
          alert("Ajax request failed! Please try again.");
        },
      });
    } else {
      $("#category_id_append_data").val(category_id);
      $(".subcategories_div").hide();
      $("#productSubCategory").html(
        '<option value="">Select Subcategory</option>'
      );
    }
  });

  $("#newProduct_savesubCategory").on("click", function (e) {
    e.preventDefault();

    // var productCategory = $("#productCategory").val();
    var productCategory = $("#modalProductCategory").val();
    var newSubCategory = $("#new_sub_category").val();

    if (productCategory === "" || newSubCategory.trim() === "") {
      Swal.fire({
        title: "Alert",
        text: "Please select a category and enter a subcategory name.",
        icon: "warning",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });

      return false;
    }

    var formData = {
      productCategory: productCategory,
      new_sub_category: newSubCategory,
    };

    $.ajax({
      url: base_url + "product/addSubCategory",
      type: "POST",
      data: formData,
      dataType: "json",
      success: function (response) {
        if (response.status === "success") {
          Swal.fire({
            title: "Success",
            text: "Subcategory added successfully!",
            icon: "success",
            confirmButtonText: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });

          $("#addNewsubCategoryModal").modal("hide");
          $("#addSubCategoryForm")[0].reset();

          var subCategoryDropdown = $("#productSubCategory");
          var subCategoryDropdownNew = $(".productSubCategory");

          subCategoryDropdown.empty();
          subCategoryDropdown.append('<option value="">Select Sub Category</option>');

          subCategoryDropdownNew.empty();
          subCategoryDropdownNew.append('<option value="">Select Sub Category</option>');

          var lastAddedSubCategoryId = null;

          $.each(
            response.product_sub_categories,
            function (index, subCategory) {
              var option = $("<option>", {
                value: subCategory.sub_category_id,
                text: subCategory.sub_category_name,
              });

              if (subCategory.sub_category_name === newSubCategory) {
                option.attr("selected", "selected");
                lastAddedSubCategoryId = subCategory.sub_category_id;
              }

              subCategoryDropdown.append(option);
              subCategoryDropdownNew.append(option);
            }
          );

          if (lastAddedSubCategoryId) {
               subCategoryDropdown.val(lastAddedSubCategoryId).trigger("change");
               subCategoryDropdownNew.val(lastAddedSubCategoryId).trigger("change");
          }

        } else if (
          response.status === "error" &&
          response.message === "This sub-category already exists!"
        ) {
          Swal.fire({
            title: "Alert",
            text: "This sub-category already exists!",
            icon: "warning",
            confirmButtonText: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
        } else {
          alert("An error occurred! Please try again.");
        }
      },
      error: function () {
        alert("AJAX request failed!");
      },
    });
  });

  // 25/03/2025
  $("#deleteCategoryModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var categoryId = button.data("id");

    $("#confirmDelete").data("id", categoryId);
  });

  $("#confirmDelete").click(function () {
    var categoryId = $(this).data("id");

    $.ajax({
      url: base_url + "product/delete_category",

      type: "POST",
      data: { category_id: categoryId },
      success: function (response) {
        Swal.fire({
          title: "Success",
          text: "Category deleted successfully!",
          icon: "success",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        location.reload();
      },
    });
  });

  // 03/04/2024

  $("#deletedepartmentModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var department_id = button.data("id");

    $("#confirmDeletedepartment").data("id", department_id);
  });

  $("#confirmDeletedepartment").click(function () {
    var department_id = $(this).data("id");

    $.ajax({
      url: base_url + "product/delete_department",

      type: "POST",
      data: { department_id: department_id },
      success: function (response) {
        Swal.fire({
          title: "Success",
          text: "Department deleted successfully!",
          icon: "success",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        location.reload();
      },
    });
  });

  // departmetn edit 03/04/2025

  $("#updatedepartment").click(function (e) {
    e.preventDefault(); // Prevent default form submission

    var department_name = $("#department_name").val();
    var departmentid = $("input[name='departmentid']").val();

    // Check if input is empty
    if (department_name.trim() === "") {
      Swal.fire({
        title: "Warning",
        text: "Department name cannot be empty!",
        icon: "warning",
        confirmButtonText: "OK",
      });
      $("#department_name").focus();
      return false;
    }

    // Update Department (Check for Duplicate)
    $.ajax({
      url: base_url + "product/updateNewDepartment",
      type: "POST",
      dataType: "json",
      data: {
        department_name: department_name,
        departmentid: departmentid,
      },
      success: function (result) {
        if (result.status === "error") {
          Swal.fire({
            title: "Error",
            text: result.message,
            icon: "error",
            confirmButtonText: "OK",
          });
          return;
        }

        Swal.fire({
          title: "Success",
          text: "Department updated successfully!",
          icon: "success",
          confirmButtonText: "OK",
        });

        $("#addnewdepartment").modal("hide");

        // Update the department dropdown dynamically
        var categoryDropdown = $("#department_id");
        categoryDropdown.html('<option value="">Select Category</option>');

        $.each(result.department, function (index, department) {
          categoryDropdown.append(
            '<option value="' +
              department.department_id +
              '"' +
              (department.department_id == result.rowId ? " selected" : "") +
              ">" +
              department.department_name +
              "</option>"
          );
        });

        loadSelectOptions(
          ".department_id",
          "department",
          "department_id",
          "department_name"
        );

        loadSelectOptions(
          "#department_id",
          "department",
          "department_id",
          "department_name"
        );
      },
      error: function (xhr, status, error) {
        Swal.fire({
          title: "Error",
          text: "An error occurred while updating the department. Please try again.",
          icon: "error",
          confirmButtonText: "OK",
        });
      },
    });
  });

  $("#deletesubCategoryModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var categoryId = button.data("id");

    $("#confirmDeletesub").data("id", categoryId);
  });

  $("#confirmDeletesub").click(function () {
    var categoryId = $(this).data("id");

    $.ajax({
      url: base_url + "product/delete_sub_category",

      type: "POST",
      data: { sub_category_id: categoryId },
      success: function (response) {
        Swal.fire({
          title: "Success",
          text: "Subcategory deleted successfully!",
          icon: "success",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        location.reload();
      },
    });
  });

  // inventory ====
  $(document).ready(function () {
    $("#checkAll").change(function () {
      // only check items that are not disabled
      $(".checkItem:not(:disabled)").prop("checked", $(this).prop("checked"));
    });

    $(".checkItem").change(function () {
      // compare only non-disabled checkboxes
      $("#checkAll").prop(
        "checked",
        $(".checkItem:checked:not(:disabled)").length === $(".checkItem:not(:disabled)").length
      );
    });

    $("#myForm").submit(function (e) {
      if ($(".checkItem:checked:not(:disabled)").length === 0) {
        alert("Please select at least one checkbox.");
        e.preventDefault(); // Prevent form submission
      }
    });
  });

});

$(document).ready(function () {
  $("#addNewsubCategory").click(function () {
    var selectedCategory = $("#productCategory").val();

    $("#modalProductCategory").val(selectedCategory).trigger("change");
  });

  $("#addNewsubCategoryEdit").click(function () {
    var selectedCategory = $("#productCategory").val();
    $("#modalProductCategory").val(selectedCategory).trigger("change");
  });

  // 28/03/2025

  $("#deleteproductmodal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var productid = button.data("id");

    $("#confirmDeleteproduct").data("id", productid);
  });

  $("#confirmDeleteproduct").click(function () {
    var productid = $(this).data("id");

    $.ajax({
      url: base_url + "product/delete_product",
      type: "POST",
      data: { productid: productid },
      success: function (response) {
        Swal.fire({
          title: "Success",
          text: "Product deleted successfully!",
          icon: "success",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        location.reload();
      },
    });
  });

  // delete supplier product 28/03/2025
  $("#deletesupplierporduct").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var productid = button.data("id");

    $("#confirmDeletesupplierpr").data("id", productid);
  });

  $("#confirmDeletesupplierpr").click(function () {
    var productid = $(this).data("id");

    $.ajax({
      url: base_url + "product/delete_supplier_product",
      type: "POST",
      data: { productid: productid },
      success: function (response) {
        Swal.fire({
          title: "Success",
          text: "Product deleted successfully!",
          icon: "success",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        location.reload();
      },
    });
  });

  // supplier product update
  $(".supplierproducttable").on("click", ".pr_supplier_action", function () {
    var row = $(this).closest("tr");

    var supplierId = row.find(".supplier_hidden_id").val();

    // if (!supplierId) {
    //     alert("Supplier ID not found!");
    //     return false;
    // }

    // Confirmation dialog
    var job = confirm(ALERT_REMOVE_ROW);
    if (!job) return false;

    $.ajax({
      data: { supplierId: supplierId },
      type: "POST",
      dataType: "json",
      url: base_url + "supplier/activationActionproduct",
      success: function (result) {
        window.location.href = base_url + "suppliers/productlist";
      },
      error: function (xhr, status, error) {
        alert("Error - " + xhr.status + ": " + xhr.statusText);
      },
    });
  });

  // delete users 02/04/2025
  $("#deleteusers").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var userid = button.data("id");

    $("#confirmdeleteusers").data("id", userid);
  });

  $("#confirmdeleteusers").click(function () {
    var userid = $(this).data("id");

    $.ajax({
      url: base_url + "user/delete_user",
      type: "POST",
      data: { userid: userid },
      success: function (response) {
        Swal.fire({
          title: "Success",
          text: "User deleted successfully!",
          icon: "success",
          confirmButtonText: "OK",
          allowEscapeKey: false,
          allowEnterKey: false,
          allowOutsideClick: false,
        });

        setTimeout(function () {
          location.reload();
        }, 1000);
      },
    });
  });
});

// check the condition for user section in customer orders new 08/04/2025

$(document).ready(function () {
  $("#custCustomer").select2();
  var selectedValue = $("#custCustomer").val();
  if (selectedValue === "") {
    $("#cpoProductDiv").addClass("disabled-bloc disabled-div");
  } else {
    $("#cpoProductDiv").removeClass("disabled-bloc disabled-div");
  }

  // check the condition for user section in package barcoding 08/04/2025

  $("#packageBarcode_customers").select2();
  var selectedValue = $("#packageBarcode_customers").val();
  if (selectedValue === "") {
    $("#barcodingPackageDiv").addClass("disabled-bloc disabled-div");
  } else {
    $("#barcodingPackageDiv").removeClass("disabled-bloc disabled-div");
  }

  $("#addStockProductuser").on("change", function () {
    var selectedValue = $(this).val();

    if (selectedValue !== "") {
      $.ajax({
        url: base_url + "user/fetch_user",
        type: "POST",
        dataType: "json",
        data: { product_id: selectedValue },
        success: function (response) {
          if (response.success) {
            var productOptions = '<option value="">Select Product</option>';
            $.each(response.products, function (index, product) {
              productOptions +=
                '<option value="' +
                product.product_id +
                '">' +
                product.product_name +
                " <small>(" +
                product.product_barcode +
                ")</small></option>";
            });

            $("#addStockProduct").html(productOptions); // Replace existing options
          }
        },
        error: function (xhr, status, error) {
          console.error("AJAX Error:", error);
        },
      });
    }
  });

  $("#custCustomerstock").change(function () {
    var custId = $("#custCustomerstock").val();

    $.ajax({
      url: base_url + "deliveries/customerfetch",
      type: "POST",
      dataType: "json",
      data: { custId: custId },
      success: function (response) {
        var $select = $("#addStockProduct");
        $select.empty();
        $select.append('<option value="">Select Product</option>');

        if (
          response.status === "success" &&
          Array.isArray(response.products) &&
          response.products.length > 0
        ) {
          var products = response.products;

          $.each(products, function (index, product) {
            var productName = product.product_name || "NA";
            var productBarcode = product.product_barcode || "NA";

            var option = `<option value="${product.product_id}">
              ${productName} (${productBarcode})
            </option>`;

            $select.append(option);
          });

          $select.trigger("change");
        } else {
          Swal.fire({
            title: ALERT_alert,
            text: "No product available.",
            icon: "warning",
            confirmButtonText: "OK",
            allowEscapeKey: false,
            allowEnterKey: false,
            allowOutsideClick: false,
          });
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error:", error);
      },
    });
  });
});

$(document).ready(function () {
  // Open modal and populate data
  $(document).on("click", ".open-modal", function () {
    let id = $(this).data("id");
    let barcode = $(this).data("barcode");
    let location = $(this).data("location");

    $("#edit-id").val(id);
    $("#edit-barcode").val(barcode);
    $("#edit-location").val(location);
    $("#editModal").modal("show");
  });

  $("#editModal").modal("hide");

  // Save changes via AJAX
  $("#saveChanges").on("click", function () {
    let id = $("#edit-id").val();
    let barcode = $("#edit-barcode").val().trim();
    let location = $("#edit-location").val().trim();

    if (!barcode || !location) {
      alert("Both fields are required");
      return;
    }

    $.ajax({
      url: base_url + "product/update_barcode_location",
      type: "POST",
      data: {
        id: id,
        barcode: barcode,
        asset_location: location,
      },
      success: function (res) {
        Swal.fire({
          title: "Success!",
          text: "Updated successfully.",
          icon: "success",
          showConfirmButton: false,
          timer: 1000,
        });
        setTimeout(() => {
          window.location.reload();
        }, 1100); // Give enough time for alert to show
      },
      error: function () {
        Swal.fire("Error", "Something went wrong.", "error");
      },
    });
  });
});

$(document).ready(function () {
  setTimeout(function () {
    $("#new_user_warehouse").css("display", "block");
  }, 1000);
});

$("#deleteUserTypeModal").on("show.bs.modal", function (event) {
  var button = $(event.relatedTarget);
  var userTypeId = button.data("id");

  $("#confirmDeleteUserType").data("id", userTypeId);
});

$("#confirmDeleteUserType").click(function () {
  var userTypeId = $(this).data("id");

  $.ajax({
    url: base_url + "user/delete_user_type",

    type: "POST",
    data: { type_id: userTypeId },
    success: function (response) {
      Swal.fire({
        title: "Success",
        text: "User type deleted successfully!",
        icon: "success",
        confirmButtonText: "OK",
        allowEscapeKey: false,
        allowEnterKey: false,
        allowOutsideClick: false,
      });
      setTimeout(function () {
        location.reload();
      }, 1000);
    },
  });
});

$("#updateProductQrSettings").click(function () {
  var qrEccLevel = $("#ecc_level").val();
  var qrSize = $("#qr_size").val();

  $.ajax({
    type: "POST",
    url: base_url + "generalSettings/updateProductQrSettings",
    data: {
      qrEccLevel: qrEccLevel,
      qrSize: qrSize,
    },
    dataType: "json",
    success: function (response) {
      if (response.status) {
        Swal.fire({
          title: "Success!",
          text: response.message,
          icon: "success",
          confirmButtonText: "OK",
        });

        setTimeout(function () {
          location.reload();
        }, 2000);
      } else {
        Swal.fire({
          title: "Error!",
          text: response.message || "Update failed.",
          icon: "error",
          confirmButtonText: "OK",
        });
      }
    },
    error: function (xhr, status, error) {
      console.log("Raw Response:", xhr.responseText);
      Swal.fire({
        title: "Request Failed!",
        text: "Status: " + status + "\nError: " + error,
        icon: "error",
      });
    },
  });
});

$(document).on("click", ".ajax-pagination a", function (e) {
  e.preventDefault();
  let pageUrl = $(this).attr("href");
  let pageNum = pageUrl.match(/\d+$/); // Get page number

  $.ajax({
    url: base_url + "product/currentstock/" + pageNum,
    type: "GET",
    data: { search: $("input[name='search']").val() }, // Adjust if search input has different name
    success: function (data) {
      $("#stock-container").html(data);
    },
  });
});

$("#searchInput").on("keyup", function () {
  var searchQuery = $(this).val();
  $.ajax({
    url: base_url + "product/ajaxSearch",
    type: "GET",
    data: { search: searchQuery },
    success: function (response) {
      $("#stock-container").html(response);
    },
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const lazyImages = document.querySelectorAll("img.lazy");

  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.classList.remove("lazy");
          obs.unobserve(img);
        }
      });
    });

    lazyImages.forEach((img) => observer.observe(img));
  } else {
    // Fallback for older browsers
    lazyImages.forEach((img) => {
      img.src = img.dataset.src;
      img.classList.remove("lazy");
    });
  }
});

//check role already exist
$("#newCustomerTypeName").keyup(function () {
  var roleValue = $("#newCustomerTypeName").val().trim();

  if (roleValue.length === 0) return;

  $.ajax({
    type: "GET",
    dataType: "json",
    url:
      base_url + "customer/isRoleNameExists/" + encodeURIComponent(roleValue),
    success: function (response) {
      if (response.exists) {
        // Show a message or clear the field
        alert("Role name already exists!");
        $("#newCustomerTypeName").val("");
      } else {
        // Optionally show valid
        console.log("Role name is available.");
      }
    },
    error: function (xhr, status, error) {
      var errorMessage = xhr.status + ": " + xhr.statusText;
      alert("Error - " + errorMessage);
    },
  });
});

// Master (module) → toggle all child tasks
$(document).on("change", ".toggle-module-permission", function () {
  var moduleId = $(this).data("module-id");
  var isChecked = $(this).is(":checked");

  $('.toggle-task-permission[data-module-id="' + moduleId + '"]')
    .prop("checked", isChecked)
    .trigger("change");
});

// Child (task) → update parent (module)
$(document).on("change", ".toggle-task-permission", function () {
  var moduleId = $(this).data("module-id");
  var $tasks = $('.toggle-task-permission[data-module-id="' + moduleId + '"]');
  var $master = $('.toggle-module-permission[data-module-id="' + moduleId + '"]');

  // If all tasks checked → master checked, else unchecked
  if ($tasks.length && $tasks.filter(":checked").length === $tasks.length) {
    $master.prop("checked", true);
  } else {
    $master.prop("checked", false);
  }
});
 
// check return qty
$(document).on("input", ".checkReturnQty", function () {
  let qty = parseFloat($(this).val());

  if (isNaN(qty) || qty < 0) {
    Swal.fire({
      title: "Warning!",
      text: ALERT_NEGATIVE_VALUE,
      icon: "warning",
      confirmButtonText: "OK",
      allowEscapeKey: false,
      allowEnterKey: false,
      allowOutsideClick: false,
    });

    $(this).val(""); // reset input
  }
});
 
$(".productCategory").on("change", function () {
  var category_id = $(this).val();
  var $row = $(this).closest("tr"); // or closest row container

  var $subcategorySelect = $row.find(".productSubCategory");
  var $subcategoryDiv = $row.find(".subcategories_div");
  var $hiddenCategoryId = $row.find(".category_id_append_data"); // if you have hidden input

  if (category_id) {
    $.ajax({
      url: base_url + "product/subCategoryFetch",
      type: "POST",
      data: { category_id: category_id },
      dataType: "json",
      success: function (response) {
        var options = '<option value="">Select Subcategory</option>';

        if (response.status === "success" && response.data.length > 0) {
          $.each(response.data, function (index, subcategory) {
            options +=
              '<option value="' +
              subcategory.sub_category_id +
              '">' +
              subcategory.sub_category_name +
              "</option>";
          });
        } else {
          options = '<option value="">No Data Available</option>';
        }

        $subcategorySelect.html(options);
        $subcategoryDiv.show();
        if ($hiddenCategoryId.length) $hiddenCategoryId.val(category_id);
      },
      error: function () {
        alert("Ajax request failed! Please try again.");
      },
    });
  } else {
    if ($hiddenCategoryId.length) $hiddenCategoryId.val("");
    $subcategoryDiv.hide();
    $subcategorySelect.html('<option value="">Select Subcategory</option>');
  }
});
 
// validation for return quantity for Return sections
$('body').on('keyup', '.checkInputVal', function () {
    let currentVal = $(this).val();
    let getId = $(this).data('id'); // Gets the ID from data-id
    let getCompareVal = $('#checkReturnQty' + getId).val(); // Correct selector!

    if (parseInt(currentVal) > parseInt(getCompareVal)) {
        // alert('Returned quantity cannot exceed!');
        Swal.fire({
              title: "Warning!",
              text: "Returned quantity cannot exceed!.",
              icon: "warning",
              confirmButtonText: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });
        $(this).val('');
    }

});

$(document).ready(function () {
    $('#permissionForm').on('submit', function (e) {
        if ($('.toggle-task-permission:checked').length === 0) {
           // alert('Please check at least one task permission.');
            Swal.fire({
              title: "Warning!",
              text: "Please check at least one task permission.",
              icon: "warning",
              confirmButtonText: "OK",
              allowEscapeKey: false,
              allowEnterKey: false,
              allowOutsideClick: false,
            });

            e.preventDefault(); // Stop form submission
        }
    });
});
 
$(document).on('click', '#saveDeliveryReturn, #saveTransferReturn', function () {
    let sum = 0;

    $('.checkInputVal').each(function () {
        let val = parseFloat($(this).val()) || 0; // convert to number, default 0
        sum += val;
    });

    if (sum <= 0) {
        alert("The Return Quantity must be greater than 0.");
        return false; // stop further processing
    }
 
});
 
let pageSize = 100;
let totalInputs = 0;
let currentPage = 1;
let generatedBarcodes = new Set();

// Handle quantity input change
$("#addStockQty").on("input", function () {
  this.value = this.value.replace(/[^0-9]/g, ''); // Allow only numbers
});

$("#addStockQty").keyup(function () {
  let stockQty = parseInt($(this).val(), 10) || 0;

  if (stockQty < 0) {
    Swal.fire({
      title: "Warning!",
      text: ALERT_NEGATIVE_VALUE,
      icon: "warning",
      confirmButtonText: "OK",
      allowEscapeKey: false,
      allowEnterKey: false,
      allowOutsideClick: false,
    });

    $(this).val(0);
    return false;
  }

  totalInputs = stockQty;
  currentPage = 1;
  renderPage(currentPage);
});

// Render paginated barcodes
function renderPage(page) {
  let container = $("#inputContainer").empty();
  let barcodeVal = $("#addStockBarcode").val();
  let barcodeStartVal = parseInt($("#addStockBarcode").attr("start-id")) || 0;
  let totalPages = Math.ceil(totalInputs / pageSize);
  let start = (page - 1) * pageSize;
  let end = Math.min(start + pageSize, totalInputs);

  generatedBarcodes.clear();

  let row;
  for (let i = start; i < end; i++) {
    const fullBarcode = `${barcodeVal}-${barcodeStartVal + i}`;
    generatedBarcodes.add(fullBarcode);

    if ((i - start) % 4 === 0) {
      row = $('<div class="row mb-3"></div>');
      container.append(row);
    }

    const inputId = `barcode_input_${i + 1}`;
    row.append(`
      <div class="col-md-3">
        <div class="form-group">
          <label>Serial Number ${i + 1}</label>
          <input type="text" class="form-control barcode-input" id="${inputId}" name="barcodeVal[]" value="${fullBarcode}">
        </div>
      </div>
    `);
  }
  attachBarcodeChangeEvents(); // Attach event listeners to new inputs

  // Pagination
  $("#pagination").html(`
    <button class="btn btn-sm btn-secondary me-2" ${page <= 1 ? "disabled" : ""} onclick="renderPage(1)">First</button>
    <button class="btn btn-sm btn-secondary me-2" ${page <= 1 ? "disabled" : ""} onclick="renderPage(${page - 1})">Previous</button>
    Page ${page} of ${totalPages}
    <button class="btn btn-sm btn-secondary ms-2" ${page >= totalPages ? "disabled" : ""} onclick="renderPage(${page + 1})">Next</button>
    <button class="btn btn-sm btn-secondary ms-2" ${page >= totalPages ? "disabled" : ""} onclick="renderPage(${totalPages})">Last</button>
  `);
}

// Attach change listener to each barcode input
function attachBarcodeChangeEvents() {
  $(".barcode-input").each(function () {
    const $input = $(this);

    // Store original value when input gets focus
    $input.on("focus", function () {
      $(this).data("old-value", $(this).val().trim());
    });

    // On change
    $input.on("change", function () {
      const newVal = $(this).val().trim();
      const oldVal = $(this).data("old-value");

      // Check duplicate in current page
      const values = $(".barcode-input").map(function () {
        return $(this).val().trim();
      }).get();

      const duplicateCount = values.filter(v => v === newVal).length;

      if (duplicateCount > 1) {
        Swal.fire({
          icon: "warning",
          title: "Duplicate!",
          text: `Barcode ${newVal} is duplicated on this page.`,
        }).then(() => {
          $(this).val(oldVal); // Revert to old value
          $(this).focus();
        });
        return;
      }
      // Check from DB
      checkBarcodeExists(newVal, (exists) => {
        if (exists) {
          Swal.fire({
            icon: "error",
            title: "Already Exists!",
            text: `Barcode ${newVal} already exists in the system.`,
          }).then(() => {
            $(this).val(oldVal); // Revert to old value
            $(this).focus();
          });
        }
      });
    });
  });
}

// AJAX call to check barcode in database
function checkBarcodeExists(barcode, callback) {
  $.ajax({
    url: base_url + "product/check_barcode_exists",  
    method: "POST",
    data: { barcode: barcode },
    success: function (response) {
      const res = JSON.parse(response);
      callback(res.exists);
    },
    error: function () {
      alert("Barcode check failed");
      callback(false);
    }
  });
}
// Expose renderPage to global
window.renderPage = renderPage;

$(document).ready(function() {
    let formSubmitting = false;

    $('#uploadForm').on('submit', function(e) { 
      e.preventDefault();

      const fileInput = $('#csv_file')[0].files;
      // Check if a file is uploaded
      if (fileInput.length === 0) {
        alert("Please upload a CSV file.");
        return false;
      }

      // Prevent double submission
      if (formSubmitting) return false;
      formSubmitting = true;

      // Disable the submit button and show spinner
      const $btn = $('#csvSubmitBtn');
      $btn.prop('disabled', true);
      $btn.find('.btn-text').addClass('d-none');
      $btn.find('.spinner-border').removeClass('d-none');

      // Submit the form
      this.submit();
    });
});

$('#searchInputProduct').on('keyup', function () {
    const query = $(this).val();

    $.ajax({
        url: base_url + "product/searchInProduct",
        type: 'GET',
        data: { search: query },
        success: function (data) {
            $('#product-main-table').html(data); // replace tbody
        }
    });
});
