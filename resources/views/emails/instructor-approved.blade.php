<!DOCTYPE html>
<html lang="en">
<body style="font-family: Arial, sans-serif; background: #07071a; color: #f8fafc; padding: 32px;">
    <div style="max-width: 560px; margin: auto; background: #0e0e29; border: 1px solid #2e2e5e; border-radius: 16px; padding: 28px;">
        <h1 style="margin: 0 0 12px; color: #a78bfa;">Welcome to Tareeqak, {{ $instructor->name }}!</h1>
        <p style="color: #cbd5e1; line-height: 1.6;">
            Your instructor account has been approved. You can now sign in to create courses, manage lessons, and view your student analytics.
        </p>
        <p style="margin-top: 24px;">
            <a href="{{ route('instructor.dashboard') }}" style="display: inline-block; background: #7c3aed; color: #fff; text-decoration: none; padding: 12px 20px; border-radius: 10px; font-weight: bold;">
                Go to Instructor Dashboard
            </a>
        </p>
    </div>
</body>
</html>
