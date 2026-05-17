/**
 * Production Management System - Main Application JavaScript
 */

// CSRF Token Helper
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

// AJAX Setup
function setupAjax() {
    // Add CSRF token to all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-Token': csrfToken
        }
    });
    
    // Global AJAX error handler
    $(document).ajaxError(function(event, jqXHR, settings, error) {
        console.error('AJAX Error:', error);
        
        if (jqXHR.status === 401) {
            window.location.href = '/login';
        } else if (jqXHR.status === 403) {
            alert('You do not have permission to perform this action.');
        }
    });
}

// Notification System
const Notification = {
    show: function(message, type = 'success', duration = 3000) {
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'error' ? 'alert-danger' : 
                          type === 'warning' ? 'alert-warning' : 'alert-info';
        
        const icon = type === 'success' ? 'check-circle' : 
                    type === 'error' ? 'exclamation-circle' : 
                    type === 'warning' ? 'exclamation-triangle' : 'info-circle';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show notification-toast" role="alert">
                <i class="fas fa-${icon}"></i> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        const alertEl = $(alertHtml).prependTo('.main-content');
        
        setTimeout(() => {
            alertEl.alert('close');
        }, duration);
    }
};

// Confirm Dialog
function confirmAction(message) {
    return confirm(message || 'Are you sure you want to proceed?');
}

// Format Numbers
function formatNumber(number, decimals = 2) {
    return parseFloat(number).toFixed(decimals).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Format Date
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Format Currency (PHP)
function formatCurrency(amount) {
    return '₱' + formatNumber(amount, 2);
}

// Loading Overlay
const Loading = {
    show: function(message = 'Loading...') {
        const overlay = `
            <div id="loadingOverlay" class="spinner-overlay">
                <div class="spinner-content">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 class="text-muted">${message}</h5>
                </div>
            </div>
        `;
        
        $('body').append(overlay);
    },
    
    hide: function() {
        $('#loadingOverlay').remove();
    }
};

// Form Validation Helper
const FormValidator = {
    validateField: function(field, rules) {
        const value = $(field).val();
        const errors = [];
        
        if (rules.required && !value) {
            errors.push('This field is required');
        }
        
        if (rules.min && value && parseFloat(value) < rules.min) {
            errors.push(`Minimum value is ${rules.min}`);
        }
        
        if (rules.max && value && parseFloat(value) > rules.max) {
            errors.push(`Maximum value is ${rules.max}`);
        }
        
        if (rules.pattern && value && !rules.pattern.test(value)) {
            errors.push('Invalid format');
        }
        
        return {
            isValid: errors.length === 0,
            errors: errors
        };
    },
    
    showFieldError: function(field, message) {
        $(field).addClass('is-invalid');
        $(field).siblings('.invalid-feedback').text(message);
    },
    
    clearFieldError: function(field) {
        $(field).removeClass('is-invalid');
        $(field).siblings('.invalid-feedback').text('');
    }
};

// Table Search
function setupTableSearch(tableId, inputId) {
    $(`#${inputId}`).on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $(`#${tableId} tbody tr`).filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
}

// Date Range Picker
function setupDateRangePicker(startInputId, endInputId) {
    const today = new Date().toISOString().split('T')[0];
    const firstDay = new Date(new Date().getFullYear(), new Date().getMonth(), 1)
                        .toISOString().split('T')[0];
    
    $(`#${startInputId}`).attr('max', today);
    $(`#${endInputId}`).attr('max', today);
    
    if (!$(`#${startInputId}`).val()) {
        $(`#${startInputId}`).val(firstDay);
    }
    
    if (!$(`#${endInputId}`).val()) {
        $(`#${endInputId}`).val(today);
    }
}

// Export Helper
function exportData(url, format) {
    const currentUrl = new URL(window.location.href);
    currentUrl.searchParams.set('format', format);
    
    window.open(url + '?' + currentUrl.searchParams.toString(), '_blank');
}

// Initialize on document ready
$(document).ready(function() {
    setupAjax();
    
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert-dismissible').fadeOut('slow');
    }, 5000);
    
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    console.log('Production Management System initialized');
});