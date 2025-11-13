// Basic DataTable
$(function(){
	$('#basicExample').DataTable({
		'iDisplayLength': 4,
		"language": {
			"lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
			"info": DT_SHOWING+"_PAGE_"+DT_OF+"_PAGES_",
		}
	});
	
});



// FPrint/Copy/CSV
$(function(){
	$('#copy-print-csv').DataTable( {
		dom: 'Bfrtip',
		buttons: [
			{ extend: 'copyHtml5', text: '<i class="fa fa-copy"></i> '+DT_COPY_ROWS },
			{ extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_EXCEL },
			{ extend: 'csvHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_CSV },
			{ extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i> '+DT_EXPORT_PDF },
			{ extend: 'print', text: '<i class="fa fa-print"></i> '+DT_PRINT }
		],
		'iDisplayLength': 5,
	});
});


// Fixed Header
$(document).ready(function(){
	// var table = $('#fixedHeader').DataTable({
	// 	fixedHeader: true,
	// 	'ordering': false,
	// 	 "processing": true,
    //     "serverSide": true,
	// 	'iDisplayLength': 5,
	// 	"language": {
	// 		"lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
	// 		"info": DT_SHOWING+"_PAGE_"+DT_OF+"_PAGES_",
	// 		"search": DT_SEARCH,
	// 		"paginate": {
	// 			"previous": DT_PREVIOUS,
	// 			"next": DT_NEXT,
	// 		}
	// 	},
	// 	dom: 'Bfrtip',
	// 	buttons: [
	// 		{ extend: 'copyHtml5', text: '<i class="fa fa-copy"></i> '+DT_COPY_ROWS },
	// 		{ extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_EXCEL },
	// 		{ extend: 'csvHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_CSV },
	// 		{ extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i> '+DT_EXPORT_PDF,
	// 			customize: function (doc) {
	// 				// Loop through each row and remove the first and last column
	// 				doc.content[1].table.body.forEach(function (row) {
	// 					row.splice(0, 1); // Remove the first column
	// 					row.splice(-1, 1); // Remove the last column
	// 				});
	// 			} },
	// 		{ extend: 'print', text: '<i class="fa fa-print"></i> '+DT_PRINT }
	// 	],
	// });

	// Commented out - will be initialized dynamically for stock movements
	// var table = $('#fixedHeader').DataTable({
	// 	fixedHeader: true,
	// 	ordering: false, 
	// 	pageLength: 25, // ✅ Load only 25 records per page from server
	// 	language: {
	// 		lengthMenu: DT_DISPLAY + "_MENU_" + DT_RECORDS,
	// 		info: DT_SHOWING + "_PAGE_" + DT_OF + "_PAGES_",
	// 		search: DT_SEARCH,
	// 		paginate: {
	// 			previous: DT_PREVIOUS,
	// 			next: DT_NEXT,
	// 		}
	// 	},
	// 	dom: 'Bfrtip',
	// 	buttons: [
	// 		{ extend: 'copyHtml5', text: '<i class="fa fa-copy"></i> ' + DT_COPY_ROWS },
	// 		{ extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> ' + DT_EXPORT_EXCEL },
	// 		{ extend: 'csvHtml5', text: '<i class="fa fa-file-excel-o"></i> ' + DT_EXPORT_CSV },
	// 		{
	// 			extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i> ' + DT_EXPORT_PDF,
	// 			customize: function (doc) {
	// 				// Loop through each row and remove the first and last column
	// 				doc.content[1].table.body.forEach(function (row) {
	// 					row.splice(0, 1); // Remove the first column
	// 					row.splice(-1, 1); // Remove the last column
	// 				});
	// 			}
	// 		},
	// 		{ extend: 'print', text: '<i class="fa fa-print"></i> ' + DT_PRINT }
	// 	]
	// });
	
 
	var storPosTable = $('#prStorPos').DataTable({
		fixedHeader: true,
		'iDisplayLength': 10,
		"language": {
			"lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
			"info": DT_SHOWING+"_PAGE_"+DT_OF+"_PAGES_",
			"paginate": {
				"previous": DT_PREVIOUS,
				"next": DT_NEXT,
			}
		},
		dom: 'Bfrtip',
		buttons: [
			{ extend: 'copyHtml5', text: '<i class="fa fa-copy"></i> '+DT_COPY_ROWS },
			{ extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_EXCEL },
			{ extend: 'csvHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_CSV },
			{ extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i> '+DT_EXPORT_PDF },
			{ extend: 'print', text: '<i class="fa fa-print"></i> '+DT_PRINT }
		],
	});
 
});
 

$(document).ready(function(){
    var table = $('#fixedHeadersubcategory').DataTable({
        fixedHeader: true, // Corrected option
        'ordering': false,
        'pageLength': 25, // Show 25 records at a time
        "language": {
            "lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
            "info": DT_SHOWING+"_PAGE_"+DT_OF+"_PAGES_",
            "search": DT_SEARCH,
            "paginate": {
                "previous": DT_PREVIOUS,
                "next": DT_NEXT
            }
        },
        dom: 'Bfrtip',
        buttons: [
            { extend: 'copyHtml5', text: '<i class="fa fa-copy"></i> '+DT_COPY_ROWS },
            { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_EXCEL },
            { extend: 'csvHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_CSV },
            { extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i> '+DT_EXPORT_PDF,
                customize: function (doc) {
                    // Remove first and last column in PDF
                    doc.content[1].table.body.forEach(function (row) {
                        row.splice(0, 1); // Remove first column
                        row.splice(-1, 1); // Remove last column
                    });
                } 
            },
            { extend: 'print', text: '<i class="fa fa-print"></i> '+DT_PRINT }
        ]
    });

    var storPosTable = $('#prStorPos').DataTable({
        fixedHeader: true, // Corrected option
        'pageLength': 25, // Show 25 records at a time
        "language": {
            "lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
            "info": DT_SHOWING+"_PAGE_"+DT_OF+"_PAGES_",
            "paginate": {
                "previous": DT_PREVIOUS,
                "next": DT_NEXT
            }
        },
        dom: 'Bfrtip',
        buttons: [
            { extend: 'copyHtml5', text: '<i class="fa fa-copy"></i> '+DT_COPY_ROWS },
            { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_EXCEL },
            { extend: 'csvHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_CSV },
            { extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i> '+DT_EXPORT_PDF },
            { extend: 'print', text: '<i class="fa fa-print"></i> '+DT_PRINT }
        ]
    });

});



// Vertical Scroll
$(function(){
	$('#scrollVertical').DataTable({
		"scrollY": "207px",
		"scrollCollapse": true,
		"paging": false,
		"bInfo" : false,
	});
});



// Row Selection
$(function(){
	$('#rowSelection').DataTable({
		'iDisplayLength': 4,
		"language": {
			"lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
			"info": DT_SHOWING+"_PAGE_"+DT_OF+"_PAGES_",
		}
	});
	var table = $('#rowSelection').DataTable();

	$('#rowSelection tbody').on( 'click', 'tr', function () {
		$(this).toggleClass('selected');
	});

	$('#button').on('click', function () {
		alert( table.rows('.selected').data().length +DT_ROWS_SELECTED );
	});
});



// Highlighting rows and columns
$(function(){
	$('#highlightRowColumn').DataTable({
		'iDisplayLength': 4,
		"language": {
			"lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
		}
	});
	var table = $('#highlightRowColumn').DataTable();  
	$('#highlightRowColumn tbody').on('mouseenter', 'td', function (){
		var colIdx = table.cell(this).index().column;
		$(table.cells().nodes()).removeClass('highlight');
		$(table.column(colIdx).nodes()).addClass('highlight');
	});
});



// Using API in callbacks
$(function(){
	$('#apiCallbacks').DataTable({
		'iDisplayLength': 4,
		"language": {
			"lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
		},
		"initComplete": function(){
			var api = this.api();
			api.$('td').on('click', function(){
			api.search(this.innerHTML).draw();
		});
		}
	});
});


// Hiding Search and Show entries
$(function(){
	$('#hideSearchExample').DataTable({
		'iDisplayLength': 4,
		"searching": false,
		"language": {
			"lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
			"info": DT_SHOWING+"_PAGE_"+DT_OF+"_PAGES_",
		}
	});
});

$(document).ready(function() {
	var table = $('#customerOrders').DataTable({
		"paging": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"pageLength": 25,
		"columnDefs": [
			{ "orderable": false, "targets": [0] } // Disable sorting on the expand button column
		]
	});

	// Store expandable row data and remove it initially
	$("#customerOrders tbody tr.p").each(function() {
		var content = $(this).find(".accordian-body").html();
		$(this).prev("tr").attr("data-details", content); // Store content in data attribute
		$(this).remove(); // Remove expandable rows initially
	});

	// Handle row expansion dynamically
	$('#customerOrders tbody').on('click', 'td.expand', function() {
		var tr = $(this).closest('tr');
		var icon = $(this).find('i');

		if (tr.next().hasClass('expandable-row')) {
			tr.next().remove(); // Remove if already expanded
			icon.removeClass('fa-caret-down').addClass('fa-caret-right');
		} else {
			var details = tr.attr("data-details"); // Get stored details
			var newRow = `
				<tr class="expandable-row">
					<td colspan="12">
						<div class="accordian-body">${details}</div>
					</td>
				</tr>`;
			$(tr).after(newRow);
			icon.removeClass('fa-caret-right').addClass('fa-caret-down');
		}
	});
});

$(document).ready(function() {
	var table = $('#deliveriesTable').DataTable({
		"paging": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"columnDefs": [
			{ "orderable": false, "targets": [0] } // Disable sorting on the expand button column
		]
	});

	// Store expandable row data and remove it initially
	$("#deliveriesTable tbody tr.p").each(function() {
		var content = $(this).find(".accordian-body").html();
		$(this).prev("tr").attr("data-details", content); // Store content in data attribute
		$(this).remove(); // Remove expandable rows initially
	});

	// Handle row expansion dynamically
	$('#deliveriesTable tbody').on('click', 'td.expand', function() {
		var tr = $(this).closest('tr');
		var icon = $(this).find('i');

		if (tr.next().hasClass('expandable-row')) {
			tr.next().remove(); // Remove if already expanded
			icon.removeClass('fa-caret-down').addClass('fa-caret-right');
		} else {
			var details = tr.attr("data-details"); // Get stored details
			var newRow = `<tr class="expandable-row">
					<td colspan="10">
						<div class="accordian-body">${details}</div> </td> </tr>`;
			$(tr).after(newRow);
			icon.removeClass('fa-caret-right').addClass('fa-caret-down');
		}
	});
});

$(document).ready(function() {
	  
	var table = $('#currentStockTable11').DataTable({
		fixedHeader: true,
		'ordering': true,
		'iDisplayLength': 40,
		"language": {
			"lengthMenu": DT_DISPLAY+"_MENU_"+DT_RECORDS,
			"info": DT_SHOWING+"_PAGE_"+DT_OF+"_PAGES_",
			"search": DT_SEARCH,
			"paginate": {
				"previous": DT_PREVIOUS,
				"next": DT_NEXT,
			}
		},
		dom: 'Bfrtip',
		buttons: [
			{ extend: 'copyHtml5', text: '<i class="fa fa-copy"></i> '+DT_COPY_ROWS },
			{ extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_EXCEL },
			{ extend: 'csvHtml5', text: '<i class="fa fa-file-excel-o"></i> '+DT_EXPORT_CSV },
			{ extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i> '+DT_EXPORT_PDF,
				customize: function (doc) {
					// Loop through each row and remove the first and last column
					doc.content[1].table.body.forEach(function (row) {
						row.splice(0, 1); // Remove the first column
						row.splice(-1, 1); // Remove the last column
					});
				} },
			{ extend: 'print', text: '<i class="fa fa-print"></i> '+DT_PRINT }
		],
	});
	var table = $('#fixedHeaderAjaxTable').DataTable({
 
		fixedHeader: true,
		ordering: false,
		processing: false, // Turn off built-in loader
		serverSide: true,
		pageLength: 25,
		ajax: {
			url: base_url + $('#fixedHeaderAjaxTable').attr('baseUrl'), // adjust path as needed
			type: "POST"
		},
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
					doc.content[1].table.body.forEach(function (row) {
						row.splice(0, 1); // Remove first column
						row.splice(-1, 1); // Remove last column
					});
				}
			},
			{ extend: 'print', text: '<i class="fa fa-print"></i> ' + DT_PRINT }
		]
	});
  
	// Show loader inside tbody before request
	table.on('preXhr.dt', function () {
		$('#fixedHeaderAjaxTable tbody').html(`
			<tr id="customLoaderRow">
				<td colspan="8" style="text-align: center; padding: 40px;">
					<i class="fa fa-spinner fa-spin fa-3x text-primary"></i>
				</td>
			</tr>
		`);
	});

	// Remove loader after data is loaded
	table.on('xhr.dt', function () {
		$('#customLoaderRow').remove();
	});

});