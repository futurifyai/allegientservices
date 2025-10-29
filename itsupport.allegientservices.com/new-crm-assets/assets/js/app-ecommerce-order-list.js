


 
$(function () {
    let t, a, s;
    s = (isDarkStyle ? ((t = config.colors_dark.borderColor), (a = config.colors_dark.bodyBg), config.colors_dark) : ((t = config.colors.borderColor), (a = config.colors.bodyBg), config.colors)).headingColor;
 
    var e, n = $(".datatables-order"),
        r = {
            1: { title: "Dispatched", class: "bg-label-warning" },
            2: { title: "Delivered", class: "bg-label-success" },
            3: { title: "Out for Delivery", class: "bg-label-primary" },
            4: { title: "Ready to Pickup", class: "bg-label-info" },
        },
        o = {
            1: { title: "Paid", class: "text-success" },
            2: { title: "Failed", class: "text-danger" },  
            3: { title: "Pending", class: "text-warning" },
           
            4: { title: "Cancelled", class: "text-secondary" } };
 
    if (n.length) {
        e = n.DataTable({
            ajax: {
                url: "BaseController/fetch_Orderlist",
                dataSrc: function (json) {
                    return json.data;
                }
            },
 
            columns: [
                // {
                //     data: "id",
                //     render: function (data) {
                //         return '<input type="checkbox" class="dt-checkboxes form-check-input">';
                //     }
                // },
 
                {
                    data: null,  
                    render: function (data, type, row) {
                        var name = row.fname || "N/A";  
                        var email = row.email || "N/A";  
               
                        return `
                            <div class="d-flex flex-column">
                                <span class="fw-bold">${name}</span>
                                <span class="text-muted">${email}</span>
                            </div>
                        `;
                    }
                },

                {
                    data: "razorpay_amount",
                    render: function (data, type, row) {
                        var baseURL = "closeData" ;
               
                        return `
                            <a href="${baseURL}" class="text-primary text-decoration-none"> 1Closed</a>
                        `;
                    }
                },
               
 
               
 
                {
                    data: "customer_name",
                    render: function (data, type, row) {
                        var id = row.id;
                        var baseURLviewOrder = "order_view?id=";
                        if (!id) {
                            return "";
                        }
                        return `<div class="d-flex flex-column"><h6 class="m-0"><a href="${baseURLviewOrder}${id}" class="text-heading text-primary" >` + "1 Open" + "</a></h6></div>";
                    }
                },

                {
                    data: "company_name",
                    render: function (data) {
                        return '<div class="d-flex flex-column"><h6 class="m-0">' + data + "</h6></div>";
                    }
                },
 
 
                {
                    data: "company_email",
                    render: function (data) {
                        return '<div class="d-flex flex-column"><h6 class="m-0">' + data + "</h6></div>";
                    }
                },
 
                {
                    data: "company_contact",
                    render: function (data) {
                        return '<div class="d-flex flex-column"><h6 class="m-0">' + data + "</h6></div>";
                    }
                },

                {
                    data: "currentdate",
                    render: function (data) {
                        var date = new Date(data);
                        return '<span class="text-nowrap">' + date.toLocaleDateString("en-US", { month: "short", day: "numeric", year: "numeric" }) + "</span>";
                    }
                },
               
               
                // {
                //     data: "razorpay_new_status",
                //     render: function (data) {
                //         var status = o[data];
                //         return status ? '<span class="badge px-2 ' + status.class + '" text-capitalized>' + status.title + "</span>" : data;
                //     }
                // },

                {
                    data: "login_status",
                    render: function (data) {
                        return '<div class="d-flex flex-column"><h6 class="m-0">' + data + "</h6></div>";
                    }
                },

 
                {
                    id: "id",
                    title: "Actions",
                    orderable: false,
                    render: function (data, type, row) {
                        var id = row.id; 
                        var baseURLresend = "resend_invite?id=";
               
                        if (!id) {
                            return ""; 
                        }
               
                        return `
                            <a href="${baseURLresend}${id}" class="text-primary text-decoration-none">Resend Invite</a>
                        `;
                    }
                }
               
               
            ],
            order: [2, "asc"], // Default sorting
            dom:
                '<"card-header py-0 d-flex flex-column flex-md-row align-items-center"<f><"d-flex align-items-center justify-content-md-end gap-2 justify-content-center"l<"dt-action-buttons"B>>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            lengthMenu: [10, 40, 60, 80, 100],
            language: {
                sLengthMenu: "_MENU_",
                search: "",
                searchPlaceholder: "Search Order",
                info: "Displaying _START_ to _END_ of _TOTAL_ entries",
                paginate: { next: '<i class="bx bx-chevron-right bx-18px"></i>', previous: '<i class="bx bx-chevron-left bx-18px"></i>' },
            },
            buttons: [
                // Export options for CSV, Excel, PDF, Print, etc.
            ],
            responsive: {
                details: {
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function (e) {
                            return "Details of " + e.data().customer_name;
                        },
                    }),
                    type: "column",
                    renderer: function (e, t, a) {
                        var rows = $.map(a, function (e, t) {
                            return "" !== e.title ? '<tr data-dt-row="' + e.rowIndex + '" data-dt-column="' + e.columnIndex + '"><td>' + e.title + ":</td> <td>" + e.data + "</td></tr>" : "";
                        }).join("");
                        return !!rows && $('<table class="table"/><tbody />').append(rows);
                    },
                },
            },
        });
 
        $(".dataTables_length").addClass("ms-n2");
        $(".dt-action-buttons").addClass("pt-0");
        $(".dataTables_filter").addClass("ms-n3 mb-0 mb-md-6");
 
        $(".datatables-order tbody").on("click", ".delete-record", function () {
            e.row($(this).parents("tr")).remove().draw();
        });
 
        setTimeout(() => {
            $(".dataTables_filter .form-control").removeClass("form-control-sm");
            $(".dataTables_length .form-select").removeClass("form-select-sm");
        }, 300);
    }
});
 
 