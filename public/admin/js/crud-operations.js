/**
 * Common CRUD Operations
 * Provides reusable functions for Create, Read, Update, Delete operations
 */

/**
 * Delete a record with SweetAlert2 confirmation
 * @param {string} url - The delete endpoint URL
 * @param {string} itemName - The name of the item being deleted (for display)
 * @param {Object} options - Configuration options
 * @param {string} options.formId - The ID of the delete form (default: 'delete-form')
 * @param {string} options.title - Custom dialog title
 * @param {string} options.message - Custom dialog message
 * @param {string} options.confirmText - Custom confirm button text
 * @param {string} options.cancelText - Custom cancel button text
 * @param {Function} options.onSuccess - Callback function on successful deletion
 * @param {Function} options.onCancel - Callback function on cancellation
 */
/**
 * Global Delete Handler
 * Automatically creates a form, adds CSRF/Method headers, and submits.
 */
function deleteRecord(url, itemName, options = {}) {
    const defaults = {
        title: "Delete Record",
        message: `Are you sure you want to delete <strong>"${itemName}"</strong>?<br><small class="text-gray-500">This action cannot be undone.</small>`,
        confirmText: "Yes, delete it",
        cancelText: "Cancel",
        // Grabs the CSRF token from the <meta> tag in your head
        csrfToken: document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content"),
    };

    const normalizedOptions =
        typeof options === "object" && options !== null ? options : {};
    const config = { ...defaults, ...normalizedOptions };

    const confirmationPromise =
        typeof window.showConfirmDialog === "function"
            ? window.showConfirmDialog({
                  title: config.title,
                  message: config.message,
                  icon: "warning",
                  confirmText: config.confirmText,
                  cancelText: config.cancelText,
              })
            : Swal.fire({
                  title: config.title,
                  html: config.message,
                  icon: "warning",
                  showCancelButton: true,
                  confirmButtonText: config.confirmText,
                  cancelButtonText: config.cancelText,
                  reverseButtons: true,
              });

    confirmationPromise.then((result) => {
        if (result.isConfirmed) {
            // 1. Create a dynamic form element
            const form = document.createElement("form");
            form.method = "POST";
            form.action = url;
            form.style.display = "none";

            // 2. Add CSRF Token
            const csrfInput = document.createElement("input");
            csrfInput.type = "hidden";
            csrfInput.name = "_token";
            csrfInput.value = config.csrfToken;

            // 3. Add Method Spoofing (DELETE)
            const methodInput = document.createElement("input");
            methodInput.type = "hidden";
            methodInput.name = "_method";
            methodInput.value = "DELETE";

            // 4. Append inputs to form, form to body, and submit
            form.appendChild(csrfInput);
            form.appendChild(methodInput);
            document.body.appendChild(form);

            // Show loading state on the button
            Swal.showLoading();

            form.submit();
        }
    });
}

/**
 * Delete multiple records with confirmation
 * @param {Array} urls - Array of delete endpoint URLs
 * @param {number} count - Number of items to delete
 * @param {Object} options - Configuration options
 */
function deleteMultipleRecords(urls, count, options = {}) {
    const defaults = {
        title: "Delete Multiple Records",
        message: `Are you sure you want to delete <strong>${count}</strong> items?<br><small class="text-gray-500">This action cannot be undone.</small>`,
        confirmText: `<i class="fas fa-trash-alt mr-2"></i>Yes, delete ${count} items`,
        cancelText: '<i class="fas fa-times mr-2"></i>Cancel',
        onSuccess: null,
    };

    const config = { ...defaults, ...options };

    showConfirmDialog({
        title: config.title,
        message: config.message,
        icon: "warning",
        confirmText: config.confirmText,
        cancelText: config.cancelText,
        confirmButtonText: config.confirmText,
    }).then((result) => {
        if (result.isConfirmed) {
            // Process deletions (you may want to handle this via AJAX)
            if (typeof config.onSuccess === "function") {
                config.onSuccess(urls);
            }
        }
    });
}

/**
 * Copy text to clipboard with feedback
 * @param {string} text - Text to copy
 * @param {string} successMessage - Message to show on success
 */
function copyToClipboard(text, successMessage = "Copied to clipboard!") {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard
            .writeText(text)
            .then(() => {
                showSuccessAlert("Success", successMessage);
            })
            .catch((err) => {
                console.error("Failed to copy:", err);
                showErrorAlert("Error", "Failed to copy to clipboard");
            });
    } else {
        // Fallback for older browsers
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();

        try {
            document.execCommand("copy");
            showSuccessAlert("Success", successMessage);
        } catch (err) {
            console.error("Fallback copy failed:", err);
            showErrorAlert("Error", "Failed to copy to clipboard");
        }

        document.body.removeChild(textArea);
    }
}

/**
 * Archive a record with confirmation
 * @param {string} url - The archive endpoint URL
 * @param {string} itemName - The name of the item being archived
 * @param {Function} onSuccess - Callback on success
 */
function archiveRecord(url, itemName, onSuccess = null) {
    showConfirmDialog({
        title: "Archive Record",
        message: `Are you sure you want to archive <strong>"${itemName}"</strong>?<br><small class="text-gray-500">You can restore it later.</small>`,
        icon: "warning",
        confirmText: '<i class="fas fa-archive mr-2"></i>Yes, archive it',
        cancelText: '<i class="fas fa-times mr-2"></i>Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit via AJAX or form
            if (typeof onSuccess === "function") {
                onSuccess(url);
            }
        }
    });
}

/**
 * Restore a record with confirmation
 * @param {string} url - The restore endpoint URL
 * @param {string} itemName - The name of the item being restored
 * @param {Function} onSuccess - Callback on success
 */
function restoreRecord(url, itemName, onSuccess = null) {
    showConfirmDialog({
        title: "Restore Record",
        message: `Are you sure you want to restore <strong>"${itemName}"</strong>?`,
        icon: "info",
        confirmText: '<i class="fas fa-undo mr-2"></i>Yes, restore it',
        cancelText: '<i class="fas fa-times mr-2"></i>Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            if (typeof onSuccess === "function") {
                onSuccess(url);
            }
        }
    });
}

/**
 * Submit a form via AJAX
 * @param {string} url - The endpoint URL
 * @param {Object} data - Form data to submit
 * @param {string} method - HTTP method (POST, PUT, PATCH, DELETE)
 * @param {Function} onSuccess - Success callback
 * @param {Function} onError - Error callback
 */
function submitAjaxForm(
    url,
    data,
    method = "POST",
    onSuccess = null,
    onError = null
) {
    $.ajax({
        url: url,
        method: method,
        data: data,
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (typeof onSuccess === "function") {
                onSuccess(response);
            }
        },
        error: function (xhr, status, error) {
            if (typeof onError === "function") {
                onError(xhr, status, error);
            } else {
                let errorMessage = "An error occurred";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                showErrorAlert("Error", errorMessage);
            }
        },
    });
}

/**
 * Approve a request with confirmation
 * @param {string} url - The approval endpoint URL
 * @param {string} itemName - The name of the item being approved
 * @param {Function} onSuccess - Callback on success
 */
function approveRequest(url, itemName, onSuccess = null) {
    showConfirmDialog({
        title: "Approve Request",
        message: `Are you sure you want to approve <strong>"${itemName}"</strong>?`,
        icon: "question",
        confirmText: '<i class="fas fa-check mr-2"></i>Yes, approve',
        cancelText: '<i class="fas fa-times mr-2"></i>Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            if (typeof onSuccess === "function") {
                onSuccess(url);
            }
        }
    });
}

/**
 * Reject a request with confirmation and optional reason
 * @param {string} url - The rejection endpoint URL
 * @param {string} itemName - The name of the item being rejected
 * @param {Function} onSuccess - Callback on success
 */
function rejectRequest(url, itemName, onSuccess = null) {
    showConfirmDialog({
        title: "Reject Request",
        message: `Are you sure you want to reject <strong>"${itemName}"</strong>?`,
        icon: "warning",
        confirmText: '<i class="fas fa-times mr-2"></i>Yes, reject',
        cancelText: '<i class="fas fa-undo mr-2"></i>Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            if (typeof onSuccess === "function") {
                onSuccess(url);
            }
        }
    });
}

/**
 * Print current page or specific element
 * @param {string} elementId - Optional element ID to print (prints whole page if not provided)
 */
function printPage(elementId = null) {
    if (elementId) {
        const element = document.getElementById(elementId);
        if (element) {
            const printWindow = window.open("", "", "height=600,width=800");
            printWindow.document.write("<html><head><title>Print</title>");
            printWindow.document.write(
                '<link rel="stylesheet" href="/assets/css/style.css">'
            );
            printWindow.document.write("</head><body>");
            printWindow.document.write(element.innerHTML);
            printWindow.document.write("</body></html>");
            printWindow.document.close();
            printWindow.print();
        }
    } else {
        window.print();
    }
}

/**
 * Download a file from URL
 * @param {string} url - The file URL
 * @param {string} filename - Optional filename
 */
function downloadFile(url, filename = null) {
    const link = document.createElement("a");
    link.href = url;
    if (filename) {
        link.download = filename;
    }
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

/**
 * Refresh page with optional delay
 * @param {number} delay - Delay in milliseconds before refresh (default: 0)
 */
function refreshPage(delay = 0) {
    setTimeout(() => {
        location.reload();
    }, delay);
}

/**
 * Toggle status (activate/deactivate) with confirmation
 * @param {string} url - The toggle status endpoint URL
 * @param {string} itemName - The name of the item being toggled
 * @param {boolean} isActive - Current status (true = active, false = inactive)
 * @param {Object} options - Configuration options
 */
function toggleStatus(url, itemName, isActive, options = {}) {
    const action = isActive ? "deactivate" : "activate";
    const actionTitle = isActive ? "Deactivate" : "Activate";
    const actionIcon = isActive ? "ban" : "check-circle";
    console.log(itemName);
    const defaults = {
        formId: "toggle-status-form",
        title: `${actionTitle} Record`,
        message: `Are you sure you want to ${action} <strong>"${itemName}"</strong>?`,
        confirmText: `<i class="fas fa-${actionIcon} mr-2"></i>Yes, ${action}`,
        cancelText: '<i class="fas fa-times mr-2"></i>Cancel',
        onSuccess: null,
        onCancel: null,
    };

    const config = { ...defaults, ...options };

    showConfirmDialog({
        title: config.title,
        message: config.message,
        icon: "question",
        confirmText: config.confirmText,
        cancelText: config.cancelText,
        confirmButtonText: config.confirmText,
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById(config.formId);
            if (form) {
                form.action = url;
                form.submit();

                if (typeof config.onSuccess === "function") {
                    config.onSuccess();
                }
            } else {
                console.error(`Form with ID "${config.formId}" not found`);
                showErrorAlert("Error", "Toggle form not found");
            }
        } else if (
            result.isDismissed &&
            typeof config.onCancel === "function"
        ) {
            config.onCancel();
        }
    });
}

/**
 * Initialize reusable AJAX CRUD handlers (search, modal fetch, form submit, 422 validation mapping)
 * @param {Object} config
 */
function initAjaxCrudModule(config = {}) {
    const defaults = {
        instanceKey: "default",
        dataTableId: "DataTable",
        searchInputSelector: "#searchInput",
        searchEnabled: true,
        formSelector: ".js-ajax-form",
        redirectOnSuccess: true,
        modalActions: [], // [{ triggerSelector: '.js-edit', modalId: 'crud__edit', urlDataAttr: 'url' }]
    };

    const settings = { ...defaults, ...config };
    const instanceKey = String(settings.instanceKey || "default");

    window.__ajaxCrudModuleInit = window.__ajaxCrudModuleInit || {};
    if (window.__ajaxCrudModuleInit[instanceKey]) {
        return;
    }
    window.__ajaxCrudModuleInit[instanceKey] = true;

    const dt =
        window.LaravelDataTables && settings.dataTableId
            ? window.LaravelDataTables[settings.dataTableId]
            : null;

    if (settings.searchEnabled) {
        const searchInput = document.querySelector(settings.searchInputSelector);
        if (dt && searchInput) {
            searchInput.addEventListener("input", function () {
                dt.search(this.value).draw();
            });
        }
    }

    const getFieldCandidates = (fieldName) => {
        const escaped =
            window.CSS && CSS.escape
                ? CSS.escape(fieldName)
                : fieldName.replace(/([\[\]\.])/g, "\\$1");
        const normalizedDot = fieldName.replace(/\[(\w+)\]/g, ".$1");
        const normalizedBracket = fieldName.replace(/\.(\w+)/g, "[$1]");

        return [
            `[name="${escaped}"]`,
            `[name="${normalizedDot}"]`,
            `[name="${normalizedBracket}"]`,
        ];
    };

    const clearValidationErrors = (form) => {
        form.querySelectorAll(".js-ajax-error").forEach((el) => el.remove());
        form.querySelectorAll(".js-error-border").forEach((el) => {
            el.classList.remove("border-red-500", "js-error-border");
        });
    };

    const applyValidationErrors = (form, errors = {}) => {
        Object.entries(errors).forEach(([field, messages]) => {
            const message = Array.isArray(messages) ? messages[0] : messages;
            if (!message) return;

            const selectors = getFieldCandidates(field);
            let input = null;

            for (const selector of selectors) {
                input = form.querySelector(selector);
                if (input) break;
            }

            if (!input) return;

            input.classList.add("border-red-500", "js-error-border");

            const wrapper =
                input.closest(".space-y-2") ||
                input.closest(".mb-6") ||
                input.parentElement;
            if (!wrapper) return;

            const oldError = wrapper.querySelector(
                `.js-ajax-error[data-field="${field}"]`
            );
            if (oldError) oldError.remove();

            const p = document.createElement("p");
            p.className = "js-ajax-error text-red-500 text-xs mt-1";
            p.dataset.field = field;
            p.textContent = message;
            wrapper.appendChild(p);
        });
    };

    const fetchModal = async (url, modalId) => {
        try {
            const response = await fetch(url, {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            if (!response.ok) return;

            const html = await response.text();
            const currentModal = document.getElementById(modalId);
            if (!currentModal) return;

            currentModal.outerHTML = html;
            toggleModal(modalId);

            document.dispatchEvent(
                new CustomEvent("modalLoaded", {
                    detail: { modalId },
                })
            );
        } catch (error) {
            console.error("Modal fetch failed", error);
        }
    };

    document.addEventListener("click", function (event) {
        for (const action of settings.modalActions) {
            const trigger = event.target.closest(action.triggerSelector);
            if (!trigger) continue;

            event.preventDefault();
            const attr = action.urlDataAttr || "url";
            const dataKey = `url${attr.charAt(0).toUpperCase()}${attr.slice(1)}`;
            const url = trigger.dataset[dataKey] || trigger.dataset.url;

            if (url) {
                fetchModal(url, action.modalId);
            }
            return;
        }
    });

    document.addEventListener("submit", async function (event) {
        const form = event.target.closest(settings.formSelector);
        if (!form) return;

        event.preventDefault();
        clearValidationErrors(form);

        const submitButton = form.querySelector('button[type="submit"]');
        const originalSubmitText = submitButton ? submitButton.innerHTML : null;

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.classList.add("opacity-60", "pointer-events-none");
            submitButton.innerHTML = "Saving...";
        }

        try {
            const response = await fetch(form.action, {
                method: "POST",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN":
                        document
                            .querySelector('meta[name="csrf-token"]')
                            ?.getAttribute("content") || "",
                    Accept: "application/json",
                },
                body: new FormData(form),
            });

            const data = await response.json().catch(() => ({}));

            if (response.status === 422) {
                applyValidationErrors(form, data.errors || {});
                return;
            }

            if (!response.ok) {
                throw new Error(data.message || "Request failed");
            }

            const modalId = form.dataset.modalId;
            if (modalId && typeof toggleModal === "function") {
                toggleModal(modalId);
            }

            if (modalId === "crud_create") {
                form.reset();
                const status = form.querySelector('[name="is_active"]');
                if (status) status.value = "1";
            }

            if (data.message) {
                if (window.Swal) {
                    await Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: data.message,
                        timer: 1400,
                        showConfirmButton: false,
                    });
                } else {
                    alert(data.message);
                }
            }

            if (settings.redirectOnSuccess) {
                const redirectUrl = data.redirect_url || window.location.href;
                window.location.href = redirectUrl;
                return;
            }

            if (dt && dt.ajax) {
                dt.ajax.reload(null, false);
            }
        } catch (error) {
            if (window.Swal) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: error.message || "Something went wrong. Please try again.",
                });
            } else {
                alert(error.message || "Something went wrong. Please try again.");
            }
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.classList.remove("opacity-60", "pointer-events-none");
                submitButton.innerHTML = originalSubmitText;
            }
        }
    });
}

window.initAjaxCrudModule = initAjaxCrudModule;

document.addEventListener("modalLoaded", function() {
    if (typeof jQuery !== 'undefined' && $.fn.select2) {
        $('.yoola-select2').each(function() {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    placeholder: $(this).data('placeholder') || 'Select...',
                    allowClear: true,
                    width: '100%',
                    minimumResultsForSearch: 0
                });
            }
        });
    }
});
