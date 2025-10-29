$(function () {
    let t, a, n;
    n = (isDarkStyle ? ((t = config.colors_dark.borderColor), (a = config.colors_dark.bodyBg), config.colors_dark) : ((t = config.colors.borderColor), (a = config.colors.bodyBg), config.colors)).headingColor;
 
    var e,
        s = $(".datatables-users"),
        o = $(".select2"),
        i = "app-user-view-account.html",
        r = { 1: { title: "Pending", class: "bg-label-warning" }, 2: { title: "Active", class: "bg-label-success" }, 3: { title: "Inactive", class: "bg-label-secondary" } };
 
    // Initialize select2 if present
    // if (o.length) {
    //     o.wrap('<div class="position-relative"></div>').select2({ placeholder: "Select Country", dropdownParent: o.parent() });
    // }
 
    // Initialize DataTable if present
    if (s.length) {
        e = s.DataTable({
            ajax: {
                url: "BaseController/fetch_Productvariant",  
                dataSrc: 'data',
                type: 'GET',
                error: function(xhr, error, thrown) {
                    console.log("Error loading data: ", error);
                }
            },
            columns: [
                { data: "id" },
                { data: "id" },
                { data: "product_name" },
                { data: "pricetype" },
                { data: "productprice" },
                { data: "discount_price" },  
                { data: "total_price" },
                { data: "created_at" },  
                { data: "status" },
                { data: "action" }
            ],
            columnDefs: [
                {
                    className: "control",
                    searchable: false,
                    orderable: false,
                    responsivePriority: 2,
                    targets: 0,
                    render: function () {
                        return "";
                    }
                },
                {
                    targets: 1,
                    orderable: false,
                    // checkboxes: { selectAllRender: '<input type="checkbox" class="form-check-input">' },
                    render: function () {
                        return '';
                    },
                    searchable: false
                },
                {
                    targets: 2,
                    responsivePriority: 4,
                    render: function (e, t, a) {
                        return `
                            <div class="d-flex justify-content-start align-items-center user-name">
                                <div class="avatar-wrapper">
                                    <div class="avatar avatar-sm me-4">
                                        ${a.variant_img
                                            ? `<img src="${a.variant_img}" alt="Product Image" class="rounded-circle">`
                                            : `<span class="avatar-initial rounded-circle bg-label-${["success", "danger", "warning", "info", "dark", "primary", "secondary"][Math.floor(6 * Math.random())]}">${a.product_name[0].toUpperCase()}</span>`}
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <a href="#" class="text-heading text-truncate">
                                        <span class="fw-medium">${a.product_name}</span>
                                    </a>
                                    <small>${a.productprice}</small>
                                </div>
                            </div>
                        `;
                    }
                },
                {
                    targets: -1,
                    title: "Actions",
                    searchable: false,
                    orderable: false,
                    render: function (e, t, a) {
                        return `
                            <div class="d-flex align-items-center">
                                <a href="javascript:;" class="btn btn-icon delete-record" data-id="${a.id}"><i class="bx bx-trash bx-md"></i></a>
                                <a href="javascript:;" class="btn btn-icon edit-record" data-id="${a.id}" data-nameimg="${a.variant_img}"> 
                                    <i class="bx bx-edit bx-md"></i>
                                </a>
                               
                            </div>
                        `;
                    }
                }
            ],
            order: [[2, "desc"]],
            language: {
                sLengthMenu: "_MENU_",
                search: "",
                searchPlaceholder: "Search Product",
                paginate: {
                    next: '<i class="bx bx-chevron-right bx-18px"></i>',
                    previous: '<i class="bx bx-chevron-left bx-18px"></i>'
                }
            },
        });
 

        $(".datatables-users tbody").on("click", ".edit-record", function () {
            var id = $(this).data("id");
            // var nameimg = $(this).data("nameimg");
            // alert(nameimg);
        
            $.ajax({
                // url: '<?= base_url('BaseController/fetch_variant'); ?>',
                url: "BaseController/fetch_variant",
                method: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function (resp) {
                    if (resp.status === "success") {
                        // Populate modal fields with fetched data
                        $('#updateID').val(resp.data.id);
                        let selectbox_product = `<option value="">Select Product</option>`;
                        if (resp.data.all_products && resp.data.all_products.length > 0) {
                            resp.data.all_products.forEach(product => {
                                const selected = (product.id === resp.data.product_id) ? 'selected' : '';
                                selectbox_product += `
                                    <option value="${product.id}:${product.name}:${product.cat_id}:${product.sub_cat_id}:${product.vendor_id}:${product.variant_img}" ${selected}>
                                        ${product.name}
                                    </option>`;
                            });
                        }
                        $('#product').html(selectbox_product);
        
                        // Populate other fields
                        $('#productprice').val(resp.data.productprice);
                        $('#productDiscountedPrice').val(resp.data.productDiscountedPrice);
                        $('#additional_info').val(resp.data.additional_info);
                        $('#system_req').val(resp.data.system_req);
                        $('#title').val(resp.data.price_title);
                        $('#price_desc').val(resp.data.price_desc);
                        $('#img').val(resp.data.variant_img);
        
                        // Handle the variant features with the repeater
                        const features = resp.data.variant_feature.split('<br>') || [];
                        const repeaterList = $('[data-repeater-list="group-a"]');
                        repeaterList.empty();
        
                        features.forEach((feature) => {
                            const repeaterItem = `
                                <div data-repeater-item>
                                    <div class="row">
                                        <div class="mb-6 col-lg-6 col-xl-8 col-12 mb-0">
                                            <label class="form-label" for="variant_feature">Variant Features</label>
                                            <input type="text" id="variant_feature" name="variant_feature" class="form-control" placeholder="Enter Variant Feature" value="${feature}" />
                                        </div>
                                        <div class="mb-6 col-lg-12 col-xl-4 col-12 d-flex align-items-end mb-0">
                                            <button class="btn btn-label-danger" data-repeater-delete>
                                                <i class="bx bx-x me-1"></i>
                                                <span class="align-middle">Delete</span>
                                            </button>
                                        </div>
                                    </div>
                                    <hr class="mt-0">
                                </div>`;
                            repeaterList.append(repeaterItem);
                        });
        
                        // Initialize the repeater for newly added items
                        repeaterList.parent().repeater({
                            show: function () {
                                $(this).slideDown();
                            },
                            hide: function (deleteElement) {
                                $(this).slideUp(deleteElement);
                            },
                        });
        
                        // Populate the price type dropdown
                        let selectbox_pricetype = `<option value="${resp.data.pricetype}" selected>${resp.data.pricetype}</option>`;
                        const pricetypes = ["1 Month", "1 Year", "2 Year", "3 Year", "Life Time"];
                        pricetypes.forEach(type => {
                            if (type !== resp.data.pricetype) {
                                selectbox_pricetype += `<option value="${type}">${type}</option>`;
                            }
                        });
                        $('#pricetype').html(selectbox_pricetype);

                        // Populate the status dropdown
                        let selectbox_status = `<option value="${resp.data.status}" selected>${resp.data.status}</option>`;
                        if (resp.data.status === "Active") {
                            selectbox_status += `<option value="Inactive">Inactive</option>`;
                        } else if (resp.data.status === "Inactive") {
                            selectbox_status += `<option value="Active">Active</option>`;
                        }
                        $('#status').html(selectbox_status);
        
                        // Open the modal
                        $('#editModal').modal('show');
                    } else {
                        toastr.error('Failed to fetch variant details');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    toastr.error('An error occurred: ' + textStatus);
                }
            });  
        });
        
        

        // Delete record functionality
        $(".datatables-users tbody").on("click", ".delete-record", function () {

            var id = $(this).data("id");

            // var formdata = new FormData($("#deleteform_id")[0]);

            $.ajax({
                url: 'BaseController/variant_del',
                method: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(resp) {
                    if (resp.success === true) {
                        toastr.success(resp.message);
                        // toastr.success('Service Delete Successfully.');
                        $("#deleteForm").modal('hide');
                        location.reload();
                       
                    } else {
                        toastr.error('Variant Delete failed');
                        // getdata(); 
                    }
                    
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    toastr.error('An error occurred: ' + textStatus);
                }
            });



            // alert(id);
            // e.row($(this).parents("tr")).remove().draw();
        });
    }
});
 
 