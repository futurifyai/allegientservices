$(function() {
    let t, s, a;
    a = (isDarkStyle ? (t = config.colors_dark.borderColor, s = config.colors_dark.bodyBg, config.colors_dark) : (t = config.colors.borderColor, s = config.colors.bodyBg, config.colors)).headingColor;
    var e, n = $(".datatables-customers"),
        o = $(".select2");
 
    o.length && (o = o).wrap('<div class="position-relative"></div>').select2({
        placeholder: "United States ",
        dropdownParent: o.parent()
    }), n.length && (e = n.DataTable({
        ajax: "BaseController/fetch_customer",
        columns: [
            { data: "fname" },     // Column for first name
            { data: "phone" },     // Column for phone number
            { data: "email" },     // Column for email address
            { data: "sname" },     // Column for surname
            { data: "country" },      // Column for country
            { data: "state" }       // Column for state
        ],
        columnDefs: [
            {
                className: "control",
                searchable: !1,
                orderable: !1,
                responsivePriority: 2,
                targets: 0,
                render: function(e, t, s, a) {
                    return "";
                }
            },
            {
                targets: 1,
                orderable: !1,
                searchable: !1,
                responsivePriority: 3,
                checkboxes: !0,
                checkboxes: {
                    selectAllRender: '<input type="checkbox" class="form-check-input">'
                },
                render: function() {
                    return '<input type="checkbox" class="dt-checkboxes form-check-input">';
                }
            },
            {
                targets: 2,
                responsivePriority: 1,
                render: function(e, t, s, a) {
                    var id = s.id;
                    var baseURLview = "order_view?id=";

                    return `<div class="d-flex justify-content-start align-items-center customer-name">
                        <div class="avatar-wrapper">
                            <div class="avatar avatar-sm me-3">` + (s.image ? '<img src="' + assetsPath + "img/avatars/" + s.image + '" alt="Avatar" class="rounded-circle">' : '<span class="avatar-initial rounded-circle bg-label-' + ["success", "danger", "warning", "info", "dark", "primary", "secondary"][Math.floor(6 * Math.random())] + '">' + (s.fname.charAt(0).toUpperCase()) + "</span>") + `</div>
                        </div>
                        <div class="d-flex flex-column"><a href="${baseURLview}${id}" class="text-heading" >
                        <span class="fw-medium">` + s.fname + " " + s.sname + "</span></a><small>" + s.email + `</small>
                        </div>
                    </div>`;
                }
            },	

            {
                targets: 3,
                render: function(e, t, s, a) {
                    return "<span>" + s.customer_number + "</span>";
                }
            },
           
            {
                targets: 4,
                render: function(e, t, s, a) {
                    return "<span>" + s.phone + "</span>";
                }
            },
            {
                targets: 5,
                render: function(e, t, s, a) {
                    return "<span>" + s.country + "</span>";  // Render city
                }
            },
            {
                targets: 6,
                render: function(e, t, s, a) {
                    return "<span>" + s.state + "</span>";  // Render state
                }
            }
        ],

        
        order: [
            [1, "asc"]
        ],
        dom: '<"card-header d-flex flex-wrap flex-md-row flex-column align-items-start align-items-sm-center py-0"<"d-flex align-items-center me-5"f><"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-md-end flex-wrap flex-sm-nowrap mb-6 mb-sm-0"lB>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        language: {
            sLengthMenu: "_MENU_",
            search: "",
            searchPlaceholder: "Search Customer",
            paginate: {
                next: '<i class="bx bx-chevron-right bx-18px"></i>',
                previous: '<i class="bx bx-chevron-left bx-18px"></i>'
            }
        },
        // buttons: [{
        //     extend: "collection",
        //     className: "btn btn-label-secondary dropdown-toggle me-4",
        //     text: '<i class="bx bx-export bx-sm me-2"></i>Export',
        //     buttons: [{
        //         extend: "print",
        //         text: '<i class="bx bx-printer me-2" ></i>Print',
        //         className: "dropdown-item",
        //         exportOptions: {
        //             columns: [1, 2, 3, 4, 5, 6],
        //             format: {
        //                 body: function(e, t, s) {
        //                     return e.length <= 0 ? e : (e = $.parseHTML(e), a = "", $.each(e, function(e, t) {
        //                         void 0 !== t.classList && t.classList.contains("customer-name") ? a += t.lastChild.firstChild.textContent : void 0 === t.innerText ? a += t.textContent : a += t.innerText;
        //                     }), a);
        //                 }
        //             }
        //         },
        //         customize: function(e) {
        //             $(e.document.body).css("color", a).css("border-color", t).css("background-color", s), $(e.document.body).find("table").addClass("compact").css("color", "inherit").css("border-color", "inherit").css("background-color", "inherit");
        //         }
        //     }, {
        //         extend: "csv",
        //         text: '<i class="bx bx-file me-2" ></i>Csv',
        //         className: "dropdown-item",
        //         exportOptions: {
        //             columns: [1, 2, 3, 4, 5, 6],
        //             format: {
        //                 body: function(e, t, s) {
        //                     return e.length <= 0 ? e : (e = $.parseHTML(e), a = "", $.each(e, function(e, t) {
        //                         void 0 !== t.classList && t.classList.contains("customer-name") ? a += t.lastChild.firstChild.textContent : void 0 === t.innerText ? a += t.textContent : a += t.innerText;
        //                     }), a);
        //                 }
        //             }
        //         }
        //     }]
        // }],

        buttons: [{
            extend: "collection",
            className: "btn btn-label-secondary dropdown-toggle me-4",
            text: '<i class="bx bx-export bx-sm me-2"></i>Export',
            buttons: [{
                extend: "print",
                text: '<i class="bx bx-printer me-2"></i>Print',
                className: "dropdown-item",
                exportOptions: {
                    columns: [1, 2, 3, 4, 5],
                    format: {
                        body: function (e) {
                            return e.length <= 0 ? e : $(e).text();
                        }
                    }
                }
            }, {
                extend: "csv",
                text: '<i class="bx bx-file me-2"></i>CSV',
                className: "dropdown-item",
                exportOptions: {
                    columns: [1, 2, 3, 4, 5],
                    format: {
                        body: function (e) {
                            return e.length <= 0 ? e : $(e).text();
                        }
                    }
                }
            }]
        }],
        responsive: {
            details: {
                display: $.fn.dataTable.Responsive.display.modal({
                    header: function(e) {
                        return "Details of " + e.data().customer;
                    }
                }),
                type: "column",
                renderer: function(e, t, s) {
                    s = $.map(s, function(e, t) {
                        return "" !== e.title ? '<tr data-dt-row="' + e.rowIndex + '" data-dt-column="' + e.columnIndex + '"><td>' + e.title + ":</td> <td>" + e.data + "</td></tr>" : "";
                    }).join("");
                    return !!s && $('<table class="table"/><tbody />').append(s);
                }
            }
        }
    }), $(".dataTables_length").addClass("ms-n2 me-2"), $(".dt-action-buttons").addClass("pt-0"), $(".dataTables_filter").addClass("ms-n3 mb-0 mb-md-6"), $(".dt-buttons").addClass("d-flex flex-wrap"));
}),

function() {
    var e = document.querySelectorAll(".phone-mask"),
        t = document.getElementById("eCommerceCustomerAddForm");
    e && e.forEach(function(e) {
        new Cleave(e, {
            phone: !0,
            phoneRegionCode: "US"
        })
    }), FormValidation.formValidation(t, {
        fields: {
            customerName: {
                validators: {
                    notEmpty: {
                        message: "Please enter fullname "
                    }
                }
            },
            customerEmail: {
                validators: {
                    notEmpty: {
                        message: "Please enter your email"
                    },
                    emailAddress: {
                        message: "The value is not a valid email address"
                    }
                }
            }
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger,
            bootstrap5: new FormValidation.plugins.Bootstrap5({
                eleValidClass: "",
                rowSelector: function(e, t) {
                    return ".mb-6"
                }
            }),
            submitButton: new FormValidation.plugins.SubmitButton,
            autoFocus: new FormValidation.plugins.AutoFocus
        }
    })
}();

