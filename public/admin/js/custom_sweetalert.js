// Global SweetAlert2 Configuration
const Swal = window.Swal;

// Custom themed configuration
const SwalConfig = Swal.mixin({
    customClass: {
        confirmButton: "swal-btn swal-btn-confirm",
        cancelButton: "swal-btn swal-btn-cancel",
        popup: "rounded-xl shadow-2xl",
        title: "text-xl font-semibold text-gray-900 font-lexend",
        htmlContainer: "text-gray-600 text-sm",
        icon: "border-0",
    },
    buttonsStyling: false,
    reverseButtons: true,
    focusConfirm: false,
    allowOutsideClick: false,
    allowEscapeKey: true,
});

// Global helper functions
window.showConfirmDialog = function (options) {
    return SwalConfig.fire({
        title: options.title || "Are you sure?",
        html: options.message || "This action cannot be undone!",
        icon: options.icon || "warning",
        showCancelButton: true,
        confirmButtonText: options.confirmText || "Yes, proceed",
        cancelButtonText: options.cancelText || "Cancel",
        ...options,
    });
};

window.showSuccessAlert = function (title, message) {
    return SwalConfig.fire({
        title: title || "Success!",
        html: message || "Operation completed successfully",
        icon: "success",
        confirmButtonText: "OK",
    });
};

window.showErrorAlert = function (title, message) {
    return SwalConfig.fire({
        title: title || "Error!",
        html: message || "Something went wrong",
        icon: "error",
        confirmButtonText: "OK",
    });
};

window.showInfoAlert = function (title, message) {
    return SwalConfig.fire({
        title: title || "Information",
        html: message || "",
        icon: "info",
        confirmButtonText: "OK",
    });
};
