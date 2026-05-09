<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signing in...</title>
    <style>
        body { margin: 0; display: flex; align-items: center; justify-content: center;
               min-height: 100vh; background: #f8fafc; font-family: sans-serif; }
        .box { text-align: center; color: #64748b; }
        .spinner { width: 40px; height: 40px; border: 3px solid #e2e8f0;
                   border-top-color: #3b82f6; border-radius: 50%;
                   animation: spin .7s linear infinite; margin: 0 auto 16px; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
<div class="box">
    <div class="spinner"></div>
    <p>Completing sign-in...</p>
</div>
<script>
(function () {
    const payload = {!! $payload !!};

    function done() {
        if (window.opener && !window.opener.closed) {
            window.opener.postMessage({ type: 'PHARMA_GOOGLE_AUTH', payload }, '*');
            window.close();
        } else {
            // Fallback: was a full redirect — store in sessionStorage and go home
            sessionStorage.setItem('pharma_google_payload', JSON.stringify(payload));
            window.location.href = '/';
        }
    }

    // Small delay so the spinner shows briefly
    setTimeout(done, 400);
})();
</script>
</body>
</html>
