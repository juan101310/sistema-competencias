:root {
    --glass-green: rgba(40, 167, 69, 0.25);
    --green-gradient: linear-gradient(135deg, rgba(40, 167, 69, 0.4), rgba(32, 201, 151, 0.4));
    --green-light: rgba(40, 167, 69, 0.1);
    --green-medium: rgba(40, 167, 69, 0.3);
    --green-dark: rgba(40, 167, 69, 0.5);
}

body {
    background: linear-gradient(-45deg, var(--green-light), var(--green-medium), rgba(40, 167, 69, 0.2), rgba(32, 201, 151, 0.2)) !important;
    background-size: 400% 400% !important;
    animation: gradientShift 15s ease infinite !important;
}

.header-section {
    background: linear-gradient(135deg, var(--green-medium), var(--green-dark));
    border: 2px solid var(--green-dark);
    box-shadow: 0 4px 15px var(--green-light);
}

.empty-state {
    background: linear-gradient(135deg, var(--green-light), var(--green-medium));
    border: 2px solid var(--green-medium);
    box-shadow: 0 4px 15px var(--green-light);
}

.btn-primary {
    background: linear-gradient(135deg, #28A745, #20C997);
    border: none;
    color: white;
    box-shadow: 0 4px 15px var(--green-light);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #20C997, #28A745);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px var(--green-medium);
}

.table-container {
    background: linear-gradient(135deg, var(--glass-green), var(--green-light));
    border: 1px solid var(--green-medium);
    box-shadow: 0 4px 15px var(--green-light);
}