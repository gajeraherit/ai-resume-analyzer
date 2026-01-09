/**
 * Main JavaScript Utilities
 * Global utilities for the AI Resume Analyzer application
 */

const AppUtils = {
    /**
     * Show loading spinner with message
     */
    showSpinner: function (message = 'Loading...') {
        // Remove existing spinner if any
        this.hideSpinner();

        const spinner = document.createElement('div');
        spinner.id = 'app-spinner';
        spinner.innerHTML = `
            <div style="
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.7);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                backdrop-filter: blur(4px);
            ">
                <div style="
                    background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(59, 130, 246, 0.1));
                    border: 1px solid rgba(139, 92, 246, 0.3);
                    border-radius: 16px;
                    padding: 32px 48px;
                    text-align: center;
                    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
                ">
                    <div class="spinner" style="
                        width: 48px;
                        height: 48px;
                        border: 4px solid rgba(139, 92, 246, 0.2);
                        border-top: 4px solid #8b5cf6;
                        border-radius: 50%;
                        animation: spin 1s linear infinite;
                        margin: 0 auto 16px;
                    "></div>
                    <p style="
                        color: #fff;
                        font-size: 1.1rem;
                        margin: 0;
                        font-weight: 500;
                    ">${message}</p>
                </div>
            </div>
        `;

        // Add spinner animation
        if (!document.getElementById('spinner-style')) {
            const style = document.createElement('style');
            style.id = 'spinner-style';
            style.textContent = `
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
            `;
            document.head.appendChild(style);
        }

        document.body.appendChild(spinner);
    },

    /**
     * Hide loading spinner
     */
    hideSpinner: function () {
        const spinner = document.getElementById('app-spinner');
        if (spinner) {
            spinner.remove();
        }
    },

    /**
     * Show alert message
     * @param {string} message - Alert message
     * @param {string} type - Alert type: 'success', 'error', 'warning', 'info'
     * @param {number} duration - Duration in milliseconds (0 for permanent)
     */
    showAlert: function (message, type = 'info', duration = 5000) {
        const alertContainer = document.getElementById('alert-container') || document.body;

        const colors = {
            success: { bg: 'rgba(34, 197, 94, 0.1)', border: '#22c55e', text: '#22c55e' },
            error: { bg: 'rgba(239, 68, 68, 0.1)', border: '#ef4444', text: '#ef4444' },
            warning: { bg: 'rgba(251, 191, 36, 0.1)', border: '#fbbf24', text: '#fbbf24' },
            info: { bg: 'rgba(59, 130, 246, 0.1)', border: '#3b82f6', text: '#3b82f6' }
        };

        const color = colors[type] || colors.info;

        const alert = document.createElement('div');
        alert.className = 'app-alert';
        alert.style.cssText = `
            background: ${color.bg};
            border: 1px solid ${color.border};
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 16px;
            color: ${color.text};
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: slideIn 0.3s ease-out;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        `;

        const icons = {
            success: '✓',
            error: '✕',
            warning: '⚠',
            info: 'ℹ'
        };

        alert.innerHTML = `
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="
                    font-size: 1.2rem;
                    font-weight: bold;
                    width: 24px;
                    height: 24px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: ${color.border};
                    color: #000;
                    border-radius: 50%;
                ">${icons[type] || icons.info}</span>
                <span>${message}</span>
            </div>
            <button onclick="this.parentElement.remove()" style="
                background: none;
                border: none;
                color: ${color.text};
                font-size: 1.5rem;
                cursor: pointer;
                padding: 0;
                width: 24px;
                height: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                opacity: 0.7;
                transition: opacity 0.2s;
            " onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">×</button>
        `;

        // Add animation style
        if (!document.getElementById('alert-style')) {
            const style = document.createElement('style');
            style.id = 'alert-style';
            style.textContent = `
                @keyframes slideIn {
                    from {
                        opacity: 0;
                        transform: translateY(-20px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                @keyframes slideOut {
                    from {
                        opacity: 1;
                        transform: translateY(0);
                    }
                    to {
                        opacity: 0;
                        transform: translateY(-20px);
                    }
                }
            `;
            document.head.appendChild(style);
        }

        alertContainer.appendChild(alert);

        // Auto remove after duration
        if (duration > 0) {
            setTimeout(() => {
                alert.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => alert.remove(), 300);
            }, duration);
        }
    },

    /**
     * Format date to readable string
     */
    formatDate: function (dateString) {
        const date = new Date(dateString);
        const options = {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        return date.toLocaleDateString('en-US', options);
    },

    /**
     * Format file size to readable string
     */
    formatFileSize: function (bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    },

    /**
     * Validate email format
     */
    isValidEmail: function (email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },

    /**
     * Debounce function
     */
    debounce: function (func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },

    /**
     * Copy text to clipboard
     */
    copyToClipboard: function (text) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => {
                this.showAlert('Copied to clipboard!', 'success', 2000);
            }).catch(() => {
                this.showAlert('Failed to copy', 'error', 2000);
            });
        } else {
            // Fallback for older browsers
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            try {
                document.execCommand('copy');
                this.showAlert('Copied to clipboard!', 'success', 2000);
            } catch (err) {
                this.showAlert('Failed to copy', 'error', 2000);
            }
            document.body.removeChild(textarea);
        }
    },

    /**
     * Handle file upload and preview
     */
    handleFileUpload: function (fileInput, previewContainer) {
        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                this.showFilePreview(file, previewContainer);
            }
        });
    },

    /**
     * Show file preview
     */
    showFilePreview: function (file, container) {
        const fileSize = this.formatFileSize(file.size);
        const fileIcon = file.type.includes('pdf') ? '📄' : '📝';

        container.innerHTML = `
            <div class="file-preview" style="
                display: flex;
                align-items: center;
                gap: 16px;
                padding: 16px;
                background: rgba(255, 255, 255, 0.05);
                border-radius: 12px;
                margin-top: 16px;
                border: 1px solid rgba(139, 92, 246, 0.3);
            ">
                <div class="file-icon" style="font-size: 2rem;">${fileIcon}</div>
                <div class="file-info" style="flex: 1;">
                    <div class="file-name" style="font-weight: 600; margin-bottom: 4px;">${file.name}</div>
                    <div class="file-size" style="color: var(--text-secondary); font-size: 0.875rem;">${fileSize}</div>
                </div>
                <button type="button" onclick="document.getElementById('resumeFile').value=''; this.parentElement.parentElement.innerHTML='';" style="
                    background: rgba(239, 68, 68, 0.1);
                    border: 1px solid #ef4444;
                    color: #ef4444;
                    padding: 8px 16px;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: 500;
                    transition: all 0.2s;
                " onmouseover="this.style.background='rgba(239, 68, 68, 0.2)'" onmouseout="this.style.background='rgba(239, 68, 68, 0.1)'">
                    Remove
                </button>
            </div>
        `;
    },

    /**
     * Initialize drag and drop functionality
     */
    initDragDrop: function (dropZone, fileInput) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
            });
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.add('drag-over');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.remove('drag-over');
            });
        });

        dropZone.addEventListener('drop', (e) => {
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];

                // Validate file type
                const allowedTypes = ['.pdf', '.docx'];
                const fileExt = '.' + file.name.split('.').pop().toLowerCase();

                if (!allowedTypes.includes(fileExt)) {
                    this.showAlert('Please upload only PDF or DOCX files', 'error');
                    return;
                }

                // Validate file size (2MB)
                const maxSize = 2 * 1024 * 1024;
                if (file.size > maxSize) {
                    this.showAlert('File size must be less than 2MB', 'error');
                    return;
                }

                // Set file to input
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                fileInput.files = dataTransfer.files;

                // Trigger change event
                const event = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(event);
            }
        });
    },

    /**
     * Animate counter from 0 to target value
     */
    animateCounter: function (element, target, duration = 1000) {
        const start = 0;
        const increment = target / (duration / 16); // 60fps
        let current = start;

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = Math.round(target);
                clearInterval(timer);
            } else {
                element.textContent = Math.round(current);
            }
        }, 16);
    }
};

// Initialize on page load
document.addEventListener('DOMContentLoaded', function () {
    // Add fade-in animations to elements
    const fadeElements = document.querySelectorAll('.fade-in');
    fadeElements.forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';

        setTimeout(() => {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, 100 * (index + 1));
    });

    // Add stagger animations
    const staggerElements = document.querySelectorAll('[class*="stagger-"]');
    staggerElements.forEach(el => {
        const match = el.className.match(/stagger-(\d+)/);
        if (match) {
            const delay = parseInt(match[1]) * 100;
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';

            setTimeout(() => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, delay);
        }
    });
});
