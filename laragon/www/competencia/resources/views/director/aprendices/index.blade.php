:root {
    --glass-green: rgba(40, 167, 69, 0.15);
    --green-gradient: linear-gradient(135deg, rgba(40, 167, 69, 0.2), rgba(32, 201, 151, 0.2));
}

body {
    background: linear-gradient(-45deg, #E9ECEF, #DEE2E6, rgba(40, 167, 69, 0.1), rgba(32, 201, 151, 0.1)) !important;
    background-size: 400% 400% !important;
    animation: gradientShift 15s ease infinite !important;
}

.header-section {
    background: var(--green-gradient);
    border: 2px solid rgba(40, 167, 69, 0.3);
}

.empty-state {
    background: var(--green-gradient);
    border: 2px solid rgba(40, 167, 69, 0.2);
}

.btn-primary {
    background: linear-gradient(135deg, #28A745, #20C997);
    border: none;
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #20C997, #28A745);
    transform: translateY(-2px);
}