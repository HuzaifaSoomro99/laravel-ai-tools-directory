<section class="py-5 bg-light border-top">

    <div class="container">

        <div class="row align-items-center">

            <!-- Text Section -->
            <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">

                <h2 class="fw-bold mb-2">
                    {{ $title ?? 'Suggest an AI Tool' }}
                </h2>

                <p class="text-muted mb-0">
                    {{ $message ?? 'If you are aware of any AI tool that is not yet listed in our directory, you can submit it here. Our team will review the suggestion and add it to the website.' }}
                </p>

            </div>

            <!-- Button Section -->
            <div class="col-md-4 text-center text-md-end">

                <button class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#ctaModal">
                    Suggest a Tool
                </button>

            </div>

        </div>

    </div>

</section>

<!-- Modal -->
<div class="modal fade" id="ctaModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <h5 class="modal-title">Submit AI Tool</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">

                <form action="/cta-submit" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Tool Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tool Link</label>
                        <input type="text" name="link" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="desc" rows="3" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Submit Suggestion
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>