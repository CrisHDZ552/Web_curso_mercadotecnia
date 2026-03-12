<style>
    :root { 
        --bs-body-bg: #f8f9fa; 
        --bs-body-color: #212529; 
    }
    .card { 
        background-color: #ffffff; 
        border-color: #dee2e6; 
    }
    .list-group-item { 
        background-color: #ffffff; 
        border-color: #dee2e6; 
    }
    .card-footer { 
        background-color: transparent; 
    }
    .form-control, .input-group-text { 
        background-color: #fff; 
        border-color: #ced4da; 
        color: #212529; 
    }
    .form-control::placeholder { 
        color: #6c757d; 
    }
    .btn-outline-primary { 
        --bs-btn-color: #0d6efd; 
        --bs-btn-border-color: #0d6efd; 
        --bs-btn-hover-bg: #0d6efd; 
        --bs-btn-hover-border-color: #0d6efd; 
    }
    .btn-outline-danger { 
        --bs-btn-color: #dc3545; 
        --bs-btn-border-color: #dc3545; 
        --bs-btn-hover-bg: #dc3545; 
        --bs-btn-hover-border-color: #dc3545; 
    }
    .avatar-card { 
        width: 100px; 
        height: 100px; 
        object-fit: cover; 
    }
    body.light-mode { 
        --bs-body-bg: #1c1c1e; 
        --bs-body-color: #ffffff; 
    }
    body.light-mode .card, 
    body.light-mode .list-group-item { 
        background-color: #2c2c2e; 
        border-color: rgba(255, 255, 255, 0.15); 
    }
    body.light-mode .form-control, 
    body.light-mode .input-group-text { 
        background-color: #2c2c2e; 
        border-color: rgba(255, 255, 255, 0.2); 
        color: #fff; 
    }
    body.light-mode .form-control::placeholder { 
        color: #8e8e93; 
    }
    body.light-mode .list-group-item .text-body-secondary {
        color: #fff !important;
    }
    body.light-mode .card-body .text-body-secondary {
        color: rgba(255, 255, 255, 0.75) !important;
    }
    @media (max-width: 576px) {
        h1.h2 {
            font-size: 1.1rem;
        }
        .input-group .form-control,
        .input-group .input-group-text {
            font-size: 0.7rem;
        }
        .avatar-card {
            width: 80px; 
            height: 80px;
        }
        .alumno-card .card-title {
            font-size: 1.0rem;
        }
        .alumno-card .list-group-item {
            font-size: 0.7rem;
            padding-top: 0.4rem;
            padding-bottom: 0.6rem;
        }
        .alumno-card .card-footer {
            text-align: center !important; 
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .alumno-card .card-footer .btn {
            width: 100%;
        }
        #detallesAlumnoModal .modal-body {
            padding: 1rem;
        }
        #detallesAlumnoModal .row.align-items-center {
            text-align: center;
        }
        #modalAvatar {
            width: 100px !important; 
            height: 100px !important;
        }
        #modalNombreCompleto {
            font-size: 1.2rem; 
        }
        .modal-body p {
            font-size: 0.8rem;
        }
        .modal-body h5 { 
            font-size: 1.0rem;
            text-align: center;
        }
        #detallesAlumnoModal .modal-body .row.text-center .col {
            flex-basis: 100%;
            margin-bottom: 1rem;
        }
        #detallesAlumnoModal .modal-body .row.text-center .col:last-child {
            margin-bottom: 0;
        }
        .progress {
            height: 20px !important; 
        }
        .progress-bar {
            font-size: 0.85rem;
        }
        .alumno-card .col-sm-8 {
            text-align: center;
        }
    }
</style>
