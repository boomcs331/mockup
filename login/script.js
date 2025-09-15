$(document).ready(function() {
    // Animation for input labels
    $('.input-group input').on('focus blur', function() {
        const $input = $(this);
        const $label = $input.next('label');
        
        if ($input.is(':focus') || $input.val() !== '') {
            $label.addClass('active');
        } else {
            $label.removeClass('active');
        }
    });

    // Form validation and submission
    $('.login-form').on('submit', function(e) {
        const username = $('#username').val().trim();
        const password = $('#password').val().trim();
        
        if (!username || !password) {
            e.preventDefault();
            
            Swal.fire({
                icon: 'warning',
                title: 'ข้อมูลไม่ครบถ้วน',
                text: 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน',
                confirmButtonText: 'ตกลง',
                confirmButtonColor: '#667eea'
            });
            
            return false;
        }
        
        // Show loading state
        const $btn = $('.login-btn');
        const originalText = $btn.html();
        
        $btn.html('<i class="fas fa-spinner fa-spin"></i> กำลังเข้าสู่ระบบ...');
        $btn.prop('disabled', true);
        
        // Simulate loading (remove this in production)
        setTimeout(() => {
            $btn.html(originalText);
            $btn.prop('disabled', false);
        }, 2000);
    });

    // Password visibility toggle
    let isPasswordVisible = false;
    
    $('#password').after('<i class="fas fa-eye password-toggle" id="togglePassword"></i>');
    
    $(document).on('click', '#togglePassword', function() {
        const passwordField = $('#password');
        const toggleIcon = $(this);
        
        if (isPasswordVisible) {
            passwordField.attr('type', 'password');
            toggleIcon.removeClass('fa-eye-slash').addClass('fa-eye');
            isPasswordVisible = false;
        } else {
            passwordField.attr('type', 'text');
            toggleIcon.removeClass('fa-eye').addClass('fa-eye-slash');
            isPasswordVisible = true;
        }
    });

    // Add CSS for password toggle
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .password-toggle {
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                cursor: pointer;
                color: #999;
                transition: color 0.3s ease;
                z-index: 2;
            }
            .password-toggle:hover {
                color: #667eea;
            }
        `)
        .appendTo('head');

    // Forgot password functionality
    $('.forgot-password').on('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'ลืมรหัสผ่าน?',
            text: 'กรุณาติดต่อผู้ดูแลระบบเพื่อรีเซ็ตรหัสผ่าน',
            icon: 'info',
            confirmButtonText: 'ตกลง',
            confirmButtonColor: '#667eea'
        });
    });

    // Add floating animation to shapes
    $('.shape').each(function(index) {
        const randomDelay = Math.random() * 2;
        const randomDuration = 4 + Math.random() * 4;
        
        $(this).css({
            'animation-delay': randomDelay + 's',
            'animation-duration': randomDuration + 's'
        });
    });

    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        // Enter key to submit form
        if (e.key === 'Enter' && !$('.login-btn').prop('disabled')) {
            $('.login-form').submit();
        }
        
        // Escape key to clear form
        if (e.key === 'Escape') {
            $('.login-form')[0].reset();
            $('.input-group label').removeClass('active');
        }
    });

    // Auto-focus on username field
    $('#username').focus();

    // Add ripple effect to button
    $('.login-btn').on('click', function(e) {
        const $btn = $(this);
        const ripple = $('<span class="ripple"></span>');
        
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.css({
            width: size,
            height: size,
            left: x,
            top: y
        });
        
        $btn.append(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });

    // Add CSS for ripple effect
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .login-btn {
                position: relative;
                overflow: hidden;
            }
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                transform: scale(0);
                animation: ripple-animation 0.6s linear;
                pointer-events: none;
            }
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `)
        .appendTo('head');
});