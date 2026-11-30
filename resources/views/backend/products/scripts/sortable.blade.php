<script type="module">
    const fileInput = $('#images');
    const sortableContainer = $('#sortable-container');

    fileInput.on('change', function(e) {
        sortableContainer.find('.js-new-card-draggable').remove();

        Array.from(fileInput[0].files).forEach((file, i) => {
            let imageUrl = URL.createObjectURL(file);

            sortableContainer.append(`<div class="card border-0 rounded js-card-draggable js-new-card-draggable">
                <img src="${imageUrl}" class="card-img w-100 h-100">
                <div class="card-img-overlay d-flex align-items-center justify-content-center">
                    <button type="button" class="btn btn-danger rounded-circle js-remove-card-draggable">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <input type="hidden" name="positions[][new]" value="${i}">
            </div>`);

            sortableContainer.find('img').last().on('load', function() {
                URL.revokeObjectURL(imageUrl);
            });
        });
    });

    sortableContainer.on('click', '.js-remove-card-draggable', function() {
        const card = $(this).closest('.js-card-draggable');
        const index = parseInt(card.find('input[name="positions[][new]"]').val());

        if (!isNaN(index)) {
            const newDataTransfer = new DataTransfer();

            Array.from(fileInput[0].files).forEach((file, i) => {
                if (i !== index) {
                    newDataTransfer.items.add(file);
                }
            });

            fileInput[0].files = newDataTransfer.files;

            sortableContainer.find('input[name="positions[][new]"]').each(function() {
                const input = $(this);
                const currentIndex = parseInt(input.val());

                if (currentIndex > index) {
                    input.val(currentIndex - 1);
                }
            });
        }

        card.remove();
    });

    Sortable.create(sortableContainer[0], {
        animation: 150,
        draggable: '.js-card-draggable',
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen'
    });
</script>
