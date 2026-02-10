@extends('admin.layout')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Community Events</h2>
        <a href="{{ route('admin.community-events.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Community Event
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($events->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Icon</th>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                                <tr>
                                    <td>{{ $event->id }}</td>
                                    <td>
                                        <i class="{{ $event->icon }} fa-2x text-primary"></i>
                                    </td>
                                    <td>
                                        <strong>{{ $event->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($event->description, 80) }}</small>
                                    </td>
                                    <td>
                                        @if($event->event_date)
                                            {{ $event->event_date->format('M d, Y') }}
                                            @if($event->event_time)
                                                <br><small class="text-muted">{{ \Carbon\Carbon::parse($event->event_time)->format('g:i A') }}</small>
                                            @endif
                                        @else
                                            <span class="text-muted">TBD</span>
                                        @endif
                                    </td>
                                    <td>{{ $event->location ?? '-' }}</td>
                                    <td>
                                        @if($event->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $event->display_order }}</td>
                                    <td>
                                        <div class="btn-group gap-2" role="group">
                                            <button type="button" 
                                                   class="btn btn-sm btn-outline-primary edit-event-btn"
                                                   data-id="{{ $event->id }}"
                                                   data-title="{{ $event->title }}"
                                                   data-description="{{ $event->description }}"
                                                   data-icon="{{ $event->icon }}"
                                                   data-event-date="{{ $event->event_date ? $event->event_date->format('Y-m-d') : '' }}"
                                                   data-event-time="{{ $event->event_time ? \Carbon\Carbon::parse($event->event_time)->format('H:i') : '' }}"
                                                   data-location="{{ $event->location }}"
                                                   data-link-url="{{ $event->link_url }}"
                                                   data-link-text="{{ $event->link_text }}"
                                                   data-display-order="{{ $event->display_order }}"
                                                   data-is-active="{{ $event->is_active ? '1' : '0' }}"
                                                   data-image-path="{{ $event->image_path }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary toggle-status-btn"
                                                    data-id="{{ $event->id }}"
                                                    data-current-status="{{ $event->is_active }}"
                                                    data-url="{{ route('admin.community-events.toggle-status', $event->id) }}">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                            <form action="{{ route('admin.community-events.destroy', $event) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Are you sure you want to delete this community event?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No community events found</h5>
                    <p class="text-muted">Start by adding your first community event.</p>
                    <a href="{{ route('admin.community-events.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Community Event
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Edit Event Modal -->
    <div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editEventModalLabel">Edit Community Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editEventForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="modal_title" class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="modal_title" name="title" required maxlength="255">
                                </div>

                                <div class="mb-3">
                                    <label for="modal_description" class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="modal_description" name="description" rows="4" required></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="modal_event_date" class="form-label">Event Date</label>
                                            <input type="date" class="form-control" id="modal_event_date" name="event_date">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="modal_event_time" class="form-label">Event Time</label>
                                            <input type="time" class="form-control" id="modal_event_time" name="event_time">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="modal_location" class="form-label">Location</label>
                                    <input type="text" class="form-control" id="modal_location" name="location" maxlength="255">
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="modal_link_url" class="form-label">Link URL</label>
                                            <input type="url" class="form-control" id="modal_link_url" name="link_url" maxlength="255">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="modal_link_text" class="form-label">Link Button Text</label>
                                            <input type="text" class="form-control" id="modal_link_text" name="link_text" maxlength="100">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="modal_icon" class="form-label">Icon (Font Awesome class)</label>
                                    <input type="text" class="form-control" id="modal_icon" name="icon" maxlength="100">
                                    <div class="form-text">
                                        Examples: <code>fas fa-users</code>, <code>fas fa-broadcast-tower</code>
                                    </div>
                                    <div class="mt-2">
                                        <span class="me-2">Preview:</span>
                                        <i id="modal_icon_preview" class="fa-2x text-primary"></i>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="modal_image" class="form-label">Event Image (optional)</label>
                                    <input type="file" class="form-control" id="modal_image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <div class="form-text">
                                        Allowed: JPEG, PNG, JPG, GIF (Max: 2MB)<br>
                                        Leave empty to keep current image.
                                    </div>
                                    <div id="modal_current_image" class="mt-2"></div>
                                </div>

                                <div class="mb-3">
                                    <label for="modal_display_order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="modal_display_order" name="display_order" min="0">
                                    <div class="form-text">Lower numbers appear first.</div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="modal_is_active" name="is_active" value="1">
                                        <label class="form-check-label" for="modal_is_active">
                                            Active (Visible on website)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle toggle status
        document.querySelectorAll('.toggle-status-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const url = this.dataset.url;

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Reload the page to show updated status
                        location.reload();
                    } else {
                        alert('Error updating status: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating status. Please try again.');
                });
            });
        });

        // Handle edit event button - open modal
        document.querySelectorAll('.edit-event-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const form = document.getElementById('editEventForm');
                
                // Set form action URL
                form.action = `/admin/community-events/${id}`;
                
                // Populate form fields
                document.getElementById('modal_title').value = this.dataset.title || '';
                document.getElementById('modal_description').value = this.dataset.description || '';
                document.getElementById('modal_icon').value = this.dataset.icon || '';
                document.getElementById('modal_event_date').value = this.dataset.eventDate || '';
                document.getElementById('modal_event_time').value = this.dataset.eventTime || '';
                document.getElementById('modal_location').value = this.dataset.location || '';
                document.getElementById('modal_link_url').value = this.dataset.linkUrl || '';
                document.getElementById('modal_link_text').value = this.dataset.linkText || '';
                document.getElementById('modal_display_order').value = this.dataset.displayOrder || '0';
                document.getElementById('modal_is_active').checked = this.dataset.isActive === '1';
                
                // Update icon preview
                const iconPreview = document.getElementById('modal_icon_preview');
                iconPreview.className = (this.dataset.icon || 'fas fa-users') + ' fa-2x text-primary';
                
                // Show current image if exists
                const currentImageDiv = document.getElementById('modal_current_image');
                if (this.dataset.imagePath) {
                    currentImageDiv.innerHTML = `
                        <p class="mb-1">Current Image:</p>
                        <img src="/storage/${this.dataset.imagePath}" alt="Current Image" class="img-thumbnail" style="max-width: 100%;">
                    `;
                } else {
                    currentImageDiv.innerHTML = '';
                }
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('editEventModal'));
                modal.show();
            });
        });

        // Update icon preview when typing
        const iconInput = document.getElementById('modal_icon');
        const iconPreview = document.getElementById('modal_icon_preview');
        if (iconInput && iconPreview) {
            iconInput.addEventListener('input', function() {
                iconPreview.className = this.value + ' fa-2x text-primary';
            });
        }
    });
    </script>
@endpush
