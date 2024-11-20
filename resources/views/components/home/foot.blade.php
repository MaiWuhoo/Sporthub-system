    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/js/all.min.js"
        integrity="sha256-KzZiKy0DWYsnwMF+X1DvQngQ2/FxF7MF3Ff72XcpuPs=" crossorigin="anonymous"></script>
    @vite('resources/js/script.js')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmLogout(logoutUrl) {
            Swal.fire({
                title: "Logout?",
                text: "Are you sure you want to log out?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, log out!",
                cancelButtonText: "Cancel",
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = logoutUrl;
                }
            });
        }

        function confirmDelete(eventId) {
            Swal.fire({
                title: "Delete?",
                text: "Are you sure you want to delete this event?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "Cancel",
            }).then((result) => {
                if (result.isConfirmed) {
                    // Perform the deletion using AJAX
                    $.ajax({
                        url: `/event/soft-delete/${eventId}`,
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            // Remove the event element from the view after successful deletion
                            $(`#event-${eventId}`).fadeOut("slow", function() {
                                $(this).remove();
                            });

                            // Display success message
                            Swal.fire({
                                icon: "success",
                                title: "Deleted",
                                text: "The event has been successfully deleted.",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        },
                        error: function() {
                            // Display error message if something goes wrong
                            Swal.fire({
                                icon: "error",
                                title: "Failed",
                                text: "An error occurred while deleting the event."
                            });
                        }
                    });
                }
            });
        }
    </script>


    @livewireScripts
    </body>

    </html>
