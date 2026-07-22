<div id="category-table-container">
    @if($categories->isEmpty())
        <div class="text-center py-5 text-muted">
            No categories found.
        </div>
    @else
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Created At</th>
                    @admin
                    <th class="text-center">Actions</th>
                    @endadmin
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->created_at->format('d M Y H:i') }}</td>
                        @admin
                        <td>
                            {{-- <a href="{{ route('category.categories.edit', $category->id) }}"
                               class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a> --}}
                            <button type="button"
                                class="btn btn-danger btn-sm deleteCategory"
                                data-url="{{ route('category.categories.destroy', $category->id) }}">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </td>
                        @endadmin
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-start mt-4" id="pagination">
            {{ $categories->links() }}
        </div>
    @endif
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).on('click', '.deleteCategory', function () {

    if (!confirm('Are you sure you want to delete this category?')) return;

    let url = $(this).data('url');
    let row = $(this).closest('tr');

    $.ajax({
        url: url,
        type: "DELETE",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (res) {
            row.fadeOut(300, function () {
                $(this).remove();
            });
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            alert('Delete failed');
        }
    });

});
</script>
