<?php $this->load->view('admin/common/headlink'); ?>
<?php $this->load->view('admin/common/sidebar'); ?>
<?php $this->load->view('admin/common/header'); ?>
<style>
    .fa-star {
        color: gray;
        cursor: pointer;
    }

    .star-rating .fa {
        color: #ccc;
        font-size: 16px;
        cursor: pointer;
    }

    .star-rating .fa.checked, .fa-star.highlighted {
        color: #ffcc00;
    }
</style>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y mx-auto">
        <div class="row">
            <div class="col-6 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                                <h5 class="mb-4 text-center">Are You Sure to Delete Review?</h5>
                                <form id="review-form" method="POST">
                                    <input type="hidden" id="review_id" name="review_id" value="<?= $review_id; ?>">
                                    <div class="mt-4">
                                        <button type="button" id="deleteUpdate" class="btn btn-primary me-sm-3 me-1">
                                            Delete
                                        </button>
                                        <button type="button" id="deleteCancel" class="btn btn-label-secondary">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('admin/common/footer'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        // Handle Delete Button
        $('#deleteUpdate').on('click', function () {
            var formData = new FormData($("#review-form")[0]);

            $.ajax({
                url: '<?= base_url('BaseController/review_del'); ?>',
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                data: formData,
                success: function (resp) {
                    if (resp.success === true) {
                        toastr.success('Review deleted successfully');
                        window.location.href = 'manageReviews';
                    } else {
                        toastr.error('Failed to delete review');
                        window.location.href = 'manageReviews';
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    toastr.error('An error occurred: ' + textStatus);
                }
            });
        });

        // Handle Cancel Button
        $('#deleteCancel').on('click', function () {
            toastr.info('Delete action canceled');
            window.location.href = 'manageReviews';
        });
    });
</script>
