$(function () {
    let e, s, n;
    n = (isDarkStyle ? ((e = config.colors_dark.borderColor), (s = config.colors_dark.bodyBg), config.colors_dark) : ((e = config.colors.borderColor), (s = config.colors.bodyBg), config.colors)).headingColor;
    var t,
        a = $(".datatables-products"),
        o = { 1: { title: "Scheduled", class: "bg-label-warning" }, 2: { title: "Publish", class: "bg-label-success" }, 3: { title: "Inactive", class: "bg-label-danger" } },
        i = { 0: { title: "Household" }, 1: { title: "Office" }, 2: { title: "Electronics" }, 3: { title: "Shoes" }, 4: { title: "Accessories" }, 5: { title: "Game" } },
        c = { 0: { title: "Out_of_Stock" }, 1: { title: "In_Stock" } },
        r = { 0: { title: "Out of Stock" }, 1: { title: "In Stock" } };
    a.length &&
        ((t = a.DataTable({
            ajax: "BaseController/fetch_Product",
            columnDefs: [
                {
                    className: "control",
                    searchable: false,
                    orderable: false,
                    responsivePriority: 2,
                    targets: 0,
                    render: function (t, e, s, n) {
                        return "";
                    },
                },
                {
                    targets: 1,
                    orderable: false,
                    checkboxes: { selectAllRender: '<input type="checkbox" class="form-check-input">' },
                    render: function () {
                        return '<input type="checkbox" class="dt-checkboxes form-check-input" >';
                    },
                    searchable: false,
                    data: 'id'  
                },
                {
                    targets: 2,
                    title: "Name",
                    responsivePriority: 1,
                    render: function (t, e, s, n) {
                        var productName = s.name || '',
                            vendor = s.vendor_name || '',
                            productImage = s.product_img || '';
                        return (
                            '<div class="d-flex justify-content-start align-items-center product-name"><div class="avatar-wrapper"><div class="avatar avatar me-4 rounded-2 bg-label-secondary">' +
                            (productImage
                                ? '<img src="uploads/' + productImage + '" alt="Category Image" class="img-fluid" style="max-width: 100px;" />'
                                : '<span class="avatar-initial rounded-2 bg-label-' +
                                  ["success", "danger", "warning", "info", "dark", "primary", "secondary"][Math.floor(6 * Math.random())] +
                                  '">' +
                                  (productName.match(/\b\w/g) || []).shift().toUpperCase() +
                                  "</span>") +
                            '</div></div><div class="d-flex flex-column"><h6 class="text-nowrap mb-0">' +
                            productName +
                            '</h6><small class="text-truncate d-none d-sm-block">' +
                            vendor +
                            "</small></div></div>"
                        );
                    },
                    data: 'name' // Ensure that 'name' is present in the data
                },
 
                {
                    targets: 3,
                    title: "Cat Name",
                    responsivePriority: 2,
                    render: function (t, e, s, n) {
                        return "<span>" + s.cat_name + "</span>";
                    },
                    data: 'cat_name' // Ensure that 'cat_name' is present in the data
                },
 
                {
                    targets: 4,
                    title: "Sub Cat Name",
                    responsivePriority: 3,
                    render: function (t, e, s, n) {
                        return "<span>" + s.sub_cat_name + "</span>";
                    },
                    data: 'sub_cat_name'
                },
               
                {
                    targets: 5,
                    title: "SKU ",
                    orderable: false,
                    responsivePriority: 4,
                    render: function (t, e, s, n) {
                        return "<span>" + s.sku + "</span>";
                    },
                    data: 'sku' 
                }, 
                 
                // {
                //     targets: 6,
                //     title: "Actual Price",
                //     responsivePriority: 5,
                //     render: function (t, e, s, n) {
                //         let actualPrice = s.actul_price;
                //         if (s.year === '1 Year') {
                //             return "<span>" + actualPrice + "</span>";
                //         } else if (s.year === '2 Year') {
                //             return "<span>" + (actualPrice * 2) + "</span>";
                //         } else if (s.year === '3 Year') {
                //             return "<span>" + (actualPrice * 3) + "</span>";
                //         } else {
                //             return "<span>" + actualPrice + "</span>";
                //         }
                //     },
                //     data: 'actul_price' 
                // },
 
 
                {
                    targets: 6,
                    title: "Bar Code ",
                    responsivePriority: 5,
                    render: function (t, e, s, n) {
                        return "<span>" + s.barcode + "</span>";  
                    },
                    data: 'borcode' 
                },
               
                // {
                //     targets: 8,
                //     title: "Discount Price",
                //     responsivePriority: 7,
                //     render: function (t, e, s, n) {
                //         return "<span>" + s.discount_price + "</span>";
                //     },
                //     data: 'discount_price' // Ensure that 'discount_price' is present in the data
                // },
                {
                    targets: 7,
                    title: "Status",
                    responsivePriority: 6,
                    render: function (t, e, s, n) {
                        return "<span>" + s.status + "</span>";  
                    },
                    data: 'status' // Ensure that 'status' is present in the data
                },
                {
                    targets: 8,
                    title: "Actions",
                    responsivePriority: 7,
                    render: function (t, e, s, n) {
                        var baseURLupdate = "product_update?id=";
                        var baseURLdelete = "product_delete_page?id=";
                        if (!s.id) {
                            return ""; // return an empty string if id is not available
                        }
           
                        // Generate the action buttons with correct URLs
                        return `
                            <div class="d-inline-block text-nowrap">
                                <!-- Edit Button -->
                                <a href="${baseURLupdate}${s.id}" class="btn btn-ripple btn-success">
                                    <i class="bx bx-edit bx-md"></i>
                                </a>
           
                                <!-- Dropdown Button for more actions -->
                                <button class="btn btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded bx-md"></i>
                                </button>
           
                                <!-- Dropdown menu -->
                                <div class="dropdown-menu dropdown-menu-end m-0">
                                    <a href="${baseURLdelete}${s.id}" class="dropdown-item">Delete</a>
                                   
                                </div>
                            </div>
                        `;
                    },
                    data: 'id' // Ensure that 'id' is present in the data
                }  
               
            ],
 
 
            // render: function (e, t, a, o) {
               
               
            //     // Returning HTML with dynamic links for Edit, View, and Suspend actions
            //     return `
            //         <div class="d-flex align-items-sm-center justify-content-sm-center">
            //             <a href="${baseURLupdate}${a.id}" class="btn btn-ripple btn-success updatebtn">
            //                 <i class="fa fa-edit"></i>
            //             </a>
 
            //             <!-- Dropdown with View and Suspend actions -->
            //             <button class="btn btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
            //                 <i class="bx bx-dots-vertical-rounded bx-md"></i>
            //             </button>
            //             <div class="dropdown-menu dropdown-menu-end m-0">
                         
            //                 <a href="${baseURLdelete}${a.id}" class="dropdown-item">Delete</a>
            //             </div>
            //         </div>
            //     `;
            // }
 
 
 
            // <---------------- Exporting functionility --------------------->
 
            order: [2, "asc"],
            dom:
                '<"card-header d-flex border-top rounded-0 flex-wrap py-0 flex-column flex-md-row align-items-start"<"me-5 ms-n4 pe-5 mb-n6 mb-md-0"f><"d-flex justify-content-start justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex flex-column align-items-start align-items-sm-center justify-content-sm-center pt-0 gap-sm-4 gap-sm-0 flex-sm-row"lB>>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            lengthMenu: [7, 10, 20, 50, 70, 100],
            language: {
                sLengthMenu: "_MENU_",
                search: "",
                searchPlaceholder: "Search Product",
                info: "Displaying _START_ to _END_ of _TOTAL_ entries",
                paginate: { next: '<i class="bx bx-chevron-right bx-18px"></i>', previous: '<i class="bx bx-chevron-left bx-18px"></i>' },
            },
            buttons: [
                {
                    extend: "collection",
                    className: "btn btn-label-secondary dropdown-toggle me-4",
                    text: '<i class="bx bx-export me-2 bx-xs"></i>Export',
                    buttons: [
                        {
                            extend: "print",
                            text: '<i class="bx bx-printer me-2" ></i>Print',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5, 6, 7],
                                format: {
                                    body: function (t, e, s) {
                                        var n;
                                        return t.length <= 0
                                            ? t
                                            : ((t = $.parseHTML(t)),
                                              (n = ""),
                                              $.each(t, function (t, e) {
                                                  void 0 !== e.classList && e.classList.contains("product-name") ? (n += e.lastChild.firstChild.textContent) : void 0 === e.innerText ? (n += e.textContent) : (n += e.innerText);
                                              }),
                                              n);
                                    },
                                },
                            },
                            customize: function (t) {
                                $(t.document.body).css("color", n).css("border-color", e).css("background-color", s),
                                    $(t.document.body).find("table").addClass("compact").css("color", "inherit").css("border-color", "inherit").css("background-color", "inherit");
                            },
                        },
                        {
                            extend: "csv",
                            text: '<i class="bx bx-file me-2" ></i>Csv',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5, 6, 7],
                                format: {
                                    body: function (t, e, s) {
                                        var n;
                                        return t.length <= 0
                                            ? t
                                            : ((t = $.parseHTML(t)),
                                              (n = ""),
                                              $.each(t, function (t, e) {
                                                  void 0 !== e.classList && e.classList.contains("product-name") ? (n += e.lastChild.firstChild.textContent) : void 0 === e.innerText ? (n += e.textContent) : (n += e.innerText);
                                              }),
                                              n);
                                    },
                                },
                            },
                        },
                        {
                            extend: "excel",
                            text: '<i class="bx bxs-file-export me-2"></i>Excel',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5, 6, 7],
                                format: {
                                    body: function (t, e, s) {
                                        var n;
                                        return t.length <= 0
                                            ? t
                                            : ((t = $.parseHTML(t)),
                                              (n = ""),
                                              $.each(t, function (t, e) {
                                                  void 0 !== e.classList && e.classList.contains("product-name") ? (n += e.lastChild.firstChild.textContent) : void 0 === e.innerText ? (n += e.textContent) : (n += e.innerText);
                                              }),
                                              n);
                                    },
                                },
                            },
                        },
                        {
                            extend: "pdf",
                            text: '<i class="bx bxs-file-pdf me-2"></i>Pdf',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5, 6, 7],
                                format: {
                                    body: function (t, e, s) {
                                        var n;
                                        return t.length <= 0
                                            ? t
                                            : ((t = $.parseHTML(t)),
                                              (n = ""),
                                              $.each(t, function (t, e) {
                                                  void 0 !== e.classList && e.classList.contains("product-name") ? (n += e.lastChild.firstChild.textContent) : void 0 === e.innerText ? (n += e.textContent) : (n += e.innerText);
                                              }),
                                              n);
                                    },
                                },
                            },
                        },
                        {
                            extend: "copy",
                            text: '<i class="bx bx-copy me-2" ></i>Copy',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5, 6, 7],
                                format: {
                                    body: function (t, e, s) {
                                        var n;
                                        return t.length <= 0
                                            ? t
                                            : ((t = $.parseHTML(t)),
                                              (n = ""),
                                              $.each(t, function (t, e) {
                                                  void 0 !== e.classList && e.classList.contains("product-name") ? (n += e.lastChild.firstChild.textContent) : void 0 === e.innerText ? (n += e.textContent) : (n += e.innerText);
                                              }),
                                              n);
                                    },
                                },
                            },
                        },
                    ],
                },
                {
                    text: '<i class="bx bx-plus me-0 me-sm-1 bx-xs"></i><span class="d-none d-sm-inline-block">Add Product</span>',
                    className: "add-new btn btn-primary",
                    action: function () {
                        var anchor = document.createElement('a');
 
                        // <----------------- listing Product view page name --------------->
                        // Correctly echo the base_url inside the JavaScript
                        anchor.href = "product";  // PHP will replace this with the correct URL when the page is rendered
                        anchor.target = "";  // Open the URL in a new tab
                        anchor.click();  // Simulate the click to open the URL
                    },
                }      
            ],
            responsive: {
                details: {
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function (t) {
                            return "Details" + t.data().name;
                        },
                    }),
                    type: "column",
                    renderer: function (t, e, s) {
                        s = $.map(s, function (t, e) {
                            return "" !== t.title ? '<tr data-dt-row="' + t.rowIndex + '" data-dt-column="' + t.columnIndex + '"><td>' + t.title + ":</td> <td>" + t.data + "</td></tr>" : "";
                        }).join("");
                        return !!s && $('<table class="table"/><tbody />').append(s);
                    },
                },
            },
 
           
            initComplete: function () {
                this.api()
                    .columns(-2)
                    .every(function () {
                        var e = this,
                            s = $('<select id="ProductStatus" class="form-select text-capitalize"><option value="">Status</option></select>')
                                .appendTo(".product_status")
                                .on("change", function () {
                                    var t = $.fn.dataTable.util.escapeRegex($(this).val());
                                    e.search(t ? "^" + t + "$" : "", !0, !1).draw();
                                });
                        e.data()
                            .unique()
                            .sort()
                            .each(function (t, e) {
                                s.append('<option value="' + o[t].title + '">' + o[t].title + "</option>");
                            });
                    }),
                    this.api()
                        .columns(3)
                        .every(function () {
                            var e = this,
                                s = $('<select id="ProductCategory" class="form-select text-capitalize"><option value="">Category</option></select>')
                                    .appendTo(".product_category")
                                    .on("change", function () {
                                        var t = $.fn.dataTable.util.escapeRegex($(this).val());
                                        e.search(t ? "^" + t + "$" : "", !0, !1).draw();
                                    });
                            e.data()
                                .unique()
                                .sort()
                                .each(function (t, e) {
                                    s.append('<option value="' + i[t].title + '">' + i[t].title + "</option>");
                                });
                        }),
                    this.api()
                        .columns(4)
                        .every(function () {
                            var e = this,
                                s = $('<select id="ProductStock" class="form-select text-capitalize"><option value=""> Stock </option></select>')
                                    .appendTo(".product_stock")
                                    .on("change", function () {
                                        var t = $.fn.dataTable.util.escapeRegex($(this).val());
                                        e.search(t ? "^" + t + "$" : "", !0, !1).draw();
                                    });
                            e.data()
                                .unique()
                                .sort()
                                .each(function (t, e) {
                                    s.append('<option value="' + c[t].title + '">' + r[t].title + "</option>");
                                });
                        });
            },
 
            initComplete: function () {
                // Filter for the 'status' column (column -2)
                this.api()
                    .columns(-2) // Targeting the status column
                    .every(function () {
                        var e = this,
                            s = $('<select id="ProductStatus" class="form-select text-capitalize"><option value="">Status</option></select>')
                                .appendTo(".product_status") // Add the filter dropdown in the desired element (e.g., `.product_status`)
                                .on("change", function () {
                                    var t = $.fn.dataTable.util.escapeRegex($(this).val());
                                    e.search(t ? "^" + t + "$" : "", true, false).draw(); // Filter by exact match (true for regex)
                                });
                        // Populate the dropdown with unique 'status' values
                        e.data()
                            .unique()
                            .sort()
                            .each(function (t) {
                                s.append('<option value="' + t + '">' + t + "</option>"); // Assuming 't' is the status value
                            });
                    }),
           
                // Filter for the 'category' column (column 3)
                this.api()
                    .columns(3) // Targeting the category column
                    .every(function () {
                        var e = this,
                            s = $('<select id="ProductCategory" class="form-select text-capitalize"><option value="">Category</option></select>')
                                .appendTo(".product_category") // Add the filter dropdown in the desired element (e.g., `.product_category`)
                                .on("change", function () {
                                    var t = $.fn.dataTable.util.escapeRegex($(this).val());
                                    e.search(t ? "^" + t + "$" : "", true, false).draw(); // Filter by exact match (true for regex)
                                });
                        // Populate the dropdown with unique 'category' values
                        e.data()
                            .unique()
                            .sort()
                            .each(function (t) {
                                s.append('<option value="' + t + '">' + t + "</option>"); 
                            });
                    }),
           
 
                   
                // Filter for the 'stock' column (column 4)
                this.api()
                    .columns(4) // Targeting the stock column
                    // .every(function () {
                    //     var e = this,
                    //         s = $('<select id="ProductStock" class="form-select text-capitalize"><option value="">Stock</option></select>')
                    //             .appendTo(".product_stock") // Add the filter dropdown in the desired element (e.g., `.product_stock`)
                    //             .on("change", function () {
                    //                 var t = $.fn.dataTable.util.escapeRegex($(this).val());
                    //                 e.search(t ? "^" + t + "$" : "", true, false).draw(); // Filter by exact match (true for regex)
                    //             });
                    //     // Populate the dropdown with unique 'stock' values (assuming stock is 'In_Stock' or 'Out_of_Stock')
                    //     e.data()
                    //         .unique()
                    //         .sort()
                    //         .each(function (t) {
                    //             s.append('<option value="' + t + '">' + t + "</option>"); // Assuming 't' is the stock status (e.g., 'In_Stock' or 'Out_of_Stock')
                    //         });
                    // });
            }
           
        })),
        $(".dataTables_length").addClass("mx-n2"),
        $(".dt-buttons").addClass("d-flex flex-wrap mb-6 mb-sm-0")),
        $(".datatables-products tbody").on("click", ".delete-record", function () {
            t.row($(this).parents("tr")).remove().draw();
        }),
        setTimeout(() => {
            $(".dataTables_filter .form-control").removeClass("form-control-sm"), $(".dataTables_length .form-select").removeClass("form-select-sm");
        }, 300);
});