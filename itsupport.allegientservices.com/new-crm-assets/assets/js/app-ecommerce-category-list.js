let commentEditor = document.querySelector(".comment-editor");
commentEditor && new Quill(commentEditor, { modules: { toolbar: ".comment-toolbar" }, placeholder: "Write a Comment...", theme: "snow" }),




$(function () {
    var o = $(".datatables-category-list");

    // o.DataTable({
    //     ajax: "BaseController/fetch_Category",
    //     columns: [
    //         { data: "" }, 
    //         { data: "image" }, 
    //         { data: "parent_categoryname" }, 
    //         { data: "category" }, 
    //         { data: "type" }, 
    //         { data: "categorytitle" }, 
    //         { data: "categorystatus" }, 
    //         { data: "created_at" }, 
    //         { data: "" } 
    //     ],

    //     columnDefs: [
    //         {
    //             targets: 0,
    //             className: "control",
    //             searchable: false,
    //             orderable: false,
    //             responsivePriority: 1,
    //             render: function (e, t, a, o) {
    //                 return ""; // Empty for control column, you can add an icon or something else if needed
    //             }
    //         },

    //         {
    //             targets: 1,
    //             orderable: false,
    //             searchable: false,
    //             responsivePriority: 2,
    //             checkboxes: true,
    //             render: function () {
    //                 return '<input type="checkbox" class="dt-checkboxes form-check-input">';
    //             }
    //         },

    //         {
    //             targets: 2,
    //             title: "Image",
    //             responsivePriority: 3,
    //             render: function (e, t, a, o) {
                   
    //                 // return a.image ? '<img src="' + assetsPath + "img/ecommerce-images/" + a.image + '" alt="Category Image" class="img-fluid" />' : '<span>No Image</span>';
    //                 return a.image ? '<img src="uploads/' + a.image + '" alt="Category Image" class="img-fluid" style="max-width: 100px;" />' : '<span>No Image</span>';
    //             }
    //         },

    //         {
    //             targets: 3,
    //             title: "Category",
    //             orderable: false,
    //             searchable: false,
    //             responsivePriority: 4,
    //             render: function (e, t, a, o) {
    //                 return a.parent_categoryname ? a.parent_categoryname : 'No Parent Category';
    //             }
    //         },

    //         {
    //             targets: 4,
    //             title: "Sub Category",
    //             render: function (e, t, a, o) {
    //                 return a.category ? a.category : 'No Category';
    //             }
    //         },

    //         {
    //             targets: 5,
    //             title: "Type",
    //             render: function (e, t, a, o) {
    //                 return a.type ? a.type : 'No Type'; 
    //             }
    //         },

    //         {
    //             targets: 6,
    //             title: "Category Title",
    //             render: function (e, t, a, o) {
    //                 // return a.categorytitle ? '<a href="' + a.categorytitle + '" target="_blank">' + a.categorytitle + '</a>' : 'No Title';
    //                 return a.categorytitle ? a.categorytitle : 'No Title'; 
    //             }
    //         },

    //         {
    //             targets: 7,
    //             title: "Status",
    //             responsivePriority: 5,
    //             render: function (e, t, a, o) {
    //                 return a.categorystatus ? a.categorystatus : 'No Status';
    //             }
    //         },

    //         {
    //             targets: 8,
    //             title: "Create Date",
    //             responsivePriority: 6,
    //             render: function (e, t, a, o) {
    //                 return a.created_at ? a.created_at : 'No Date';
    //             }
    //         },


    //         {
    //             targets: 9,
    //             title: "Actions",
    //             searchable: false,
    //             orderable: false,
    //             render: function (e, t, a, o) {
    //                 var baseURLupdate = "category_update?id=";
    //                 var baseURLdelete = "cat_delete_page?id=";
                    
    //                 // Returning HTML with dynamic links for Edit, View, and Suspend actions
    //                 return `
    //                     <div class="d-flex align-items-sm-center justify-content-sm-center">
    //                         <a href="${baseURLupdate}${a.id}" class="btn btn-ripple btn-success updatebtn">
    //                             <i class="fa fa-edit"></i>
    //                         </a>

    //                         <!-- Dropdown with View and Suspend actions -->
    //                         <button class="btn btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
    //                             <i class="bx bx-dots-vertical-rounded bx-md"></i>
    //                         </button>
    //                         <div class="dropdown-menu dropdown-menu-end m-0">
                              
    //                             <a href="${baseURLdelete}${a.id}" class="dropdown-item">Delete</a>
    //                         </div>
    //                     </div>
    //                 `;
    //             }
    //         }
            
            
    //     ],

    //     order: [3, "desc"], 
    //     dom: '<"card-header d-flex flex-wrap py-0 flex-column flex-sm-row"<f><"d-flex justify-content-center justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex justify-content-center flex-md-row align-items-baseline"lB>>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
    //     lengthMenu: [7, 10, 20, 50, 70, 100],
    //     language: {
    //         sLengthMenu: "_MENU_",
    //         search: "",
    //         searchPlaceholder: "Search Category",
    //         paginate: {
    //             next: '<i class="bx bx-chevron-right bx-18px"></i>',
    //             previous: '<i class="bx bx-chevron-left bx-18px"></i>'
    //         }
    //     },
    //     buttons: [
    //         {
    //             text: '<i class="bx bx-plus bx-sm me-0 me-sm-2"></i><span class="d-none d-sm-inline-block">Add Category</span>',
    //             className: "add-new btn btn-primary ms-2",
    //             attr: { "data-bs-toggle": "offcanvas", "data-bs-target": "#offcanvasEcommerceCategoryList" },
    //         },
    //     ],
    //     responsive: {
    //         details: {
    //             display: $.fn.dataTable.Responsive.display.modal({
    //                 header: function (e) {
    //                     return "Details of " + e.data().category;
    //                 }
    //             }),
    //             type: "column",
    //             renderer: function (e, t, a) {
    //                 a = $.map(a, function (e, t) {
    //                     return "" !== e.title ? '<tr data-dt-row="' + e.rowIndex + '" data-dt-column="' + e.columnIndex + '"><td> ' + e.title + ':</td> <td class="ps-0">' + e.data + "</td></tr>" : "";
    //                 }).join("");
    //                 return !!a && $('<table class="table"/><tbody />').append(a);
    //             }
    //         }
    //     }
    // });

    o.DataTable({
        ajax: "BaseController/fetch_Category",
        columns: [
            { data: "" },
            { data: "image" },
            { data: "parent_categoryname" },
            { data: "category" },
            { data: "descriptions" },
            { data: "type" },
            { data: "categorytitle" },
            { data: "categorystatus" },
            { data: "created_at" },
            { data: "" }
        ],
 
        columnDefs: [
            {
                targets: 0,
                className: "control",
                searchable: false,
                orderable: false,
                responsivePriority: 1,
                render: function (e, t, a, o) {
                    return ""; // Empty for control column, you can add an icon or something else if needed
                }
            },
 
            {
                targets: 1,
                orderable: false,
                searchable: false,
                responsivePriority: 2,
                checkboxes: true,
                render: function () {
                    return '<input type="checkbox" class="dt-checkboxes form-check-input">';
                }
            },
 
            {
                targets: 2,
                title: "Image",
                responsivePriority: 3,
                render: function (e, t, a, o) {
                   
                    // return a.image ? '<img src="' + assetsPath + "img/ecommerce-images/" + a.image + '" alt="Category Image" class="img-fluid" />' : '<span>No Image</span>';
                    return a.image ? '<img src="uploads/' + a.image + '" alt="Category Image" class="img-fluid" style="max-width: 100px;" />' : '<span>No Image</span>';
                }
            },
 
            {
                targets: 3,
                title: "Category",
                orderable: false,
                searchable: false,
                responsivePriority: 4,
                render: function (e, t, a, o) {
                    return a.parent_categoryname ? a.parent_categoryname : 'No Parent Category';
                }
            },
 
            {
                targets: 4,
                title: "Sub Category",
                render: function (e, t, a, o) {
                    return a.category ? a.category : 'No Category';
                }
            },
 
            {
                targets: 5,
                title: "Type",
                render: function (e, t, a, o) {
                    return a.type ? a.type : 'No Type';
                }
            },
 
            {
                targets: 6,
                title: "Category Title",
                render: function (e, t, a, o) {
                    // return a.categorytitle ? '<a href="' + a.categorytitle + '" target="_blank">' + a.categorytitle + '</a>' : 'No Title';
                    return a.categorytitle ? a.categorytitle : 'No Title';
                }
            },
            {
                targets: 7,
                title: "Category Description",
                render: function (e, t, a, o) {
                    // return a.categorytitle ? '<a href="' + a.categorytitle + '" target="_blank">' + a.categorytitle + '</a>' : 'No Title';
                    return a.descriptions ? a.descriptions : 'No Description';
                }
            },
            {
                targets: 8,
                title: "Status",
                responsivePriority: 5,
                render: function (e, t, a, o) {
                    return a.categorystatus ? a.categorystatus : 'No Status';
                }
            },
 
            {
                targets: 9,
                title: "Create Date",
                responsivePriority: 6,
                render: function (e, t, a, o) {
                    return a.created_at ? a.created_at : 'No Date';
                }
            },
 
 
            {
                targets: 10,
                title: "Actions",
                searchable: false,
                orderable: false,
                render: function (e, t, a, o) {
                    var baseURLupdate = "category_update?id=";
                    var baseURLdelete = "cat_delete_page?id=";
                   
                    // Returning HTML with dynamic links for Edit, View, and Suspend actions
                    return `
                        <div class="d-flex align-items-sm-center justify-content-sm-center">
                            <a href="${baseURLupdate}${a.id}" class="btn btn-ripple btn-success updatebtn">
                                <i class="fa fa-edit"></i>
                            </a>
 
                            <!-- Dropdown with View and Suspend actions -->
                            <button class="btn btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded bx-md"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end m-0">
                             
                                <a href="${baseURLdelete}${a.id}" class="dropdown-item">Delete</a>
                            </div>
                        </div>
                    `;
                }
            }
           
           
        ],
 
        order: [3, "desc"],
        dom: '<"card-header d-flex flex-wrap py-0 flex-column flex-sm-row"<f><"d-flex justify-content-center justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex justify-content-center flex-md-row align-items-baseline"lB>>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        lengthMenu: [7, 10, 20, 50, 70, 100],
        language: {
            sLengthMenu: "_MENU_",
            search: "",
            searchPlaceholder: "Search Category",
            paginate: {
                next: '<i class="bx bx-chevron-right bx-18px"></i>',
                previous: '<i class="bx bx-chevron-left bx-18px"></i>'
            }
        },
        buttons: [
            {
                text: '<i class="bx bx-plus bx-sm me-0 me-sm-2"></i><span class="d-none d-sm-inline-block">Add Category</span>',
                className: "add-new btn btn-primary ms-2",
                attr: { "data-bs-toggle": "offcanvas", "data-bs-target": "#offcanvasEcommerceCategoryList" },
            },
        ],
        responsive: {
            details: {
                display: $.fn.dataTable.Responsive.display.modal({
                    header: function (e) {
                        return "Details of " + e.data().category;
                    }
                }),
                type: "column",
                renderer: function (e, t, a) {
                    a = $.map(a, function (e, t) {
                        return "" !== e.title ? '<tr data-dt-row="' + e.rowIndex + '" data-dt-column="' + e.columnIndex + '"><td> ' + e.title + ':</td> <td class="ps-0">' + e.data + "</td></tr>" : "";
                    }).join("");
                    return !!a && $('<table class="table"/><tbody />').append(a);
                }
            }
        }
    });
});





    
    (function () {
        var e = document.getElementById("eCommerceCategoryListForm");
        FormValidation.formValidation(e, {
            fields: { categoryTitle: { validators: { notEmpty: { message: "Please enter category title" } } }, slug: { validators: { notEmpty: { message: "Please enter slug" } } } },
            plugins: {
                trigger: new FormValidation.plugins.Trigger(),
                bootstrap5: new FormValidation.plugins.Bootstrap5({
                    eleValidClass: "is-valid",
                    rowSelector: function (e, t) {
                        return ".mb-6";
                    },
                }),
                submitButton: new FormValidation.plugins.SubmitButton(),
                autoFocus: new FormValidation.plugins.AutoFocus(),
            },
        });
    })();

//     <script>

// $(document).ready(function(){
      
//   // Fetch Category data from the server
//       function getdataCat(){
      
//         $.ajax({
//             url: '<?= base_url('BaseController/CategoryData'); ?>',  
//             method: 'POST',
//             dataType: 'json',
//             data: {},
//             success: function(resp) {
//                 var selectbox = '<option selected value="0">Category Itself</option>';
//                 if (resp.data.length > 0) {
                  
//                     resp.data.forEach(function(category) {
//                       console.log(category);
//                         if(category.categorytypeid == 0){
//                             selectbox += `<option value="${category.id}:${category.category}"> ${category.category}</option>`;
//                         }
//                     });
//                 } else {
//                     selectbox += `<option value="">No Data Found</option>`;
//                 }
//                 $('#subcategorytype_menus').html(selectbox);
//             },
//             error: function(jqXHR, textStatus, errorThrown) {
//                 toastr.error('An error occurred while fetching categories: ' + textStatus);
//             }
//         });
//       }
//       getdataCat();
//     });
//     </script>


    
