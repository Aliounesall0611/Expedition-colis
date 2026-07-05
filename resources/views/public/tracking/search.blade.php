<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi de colis - YONEMAKO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5efe0 0%, #fff8f0 100%);
            min-height: 100vh;
        }

        .tracking-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .btn-search {
            background: #ffd078;
            color: #2c1a0a;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 208, 120, 0.4);
            background: #ffc844;
        }

        .form-control:focus {
            border-color: #ffd078;
            box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tracking-card">
                    <div class="p-4 text-center" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 100%);">
                        <i class="fas fa-box-open fa-3x mb-2" style="color: #ffd078;"></i>
                        <h2 class="fw-bold text-white">Suivi de colis</h2>
                        <p class="text-white-50">Entrez votre numéro de référence pour suivre votre colis</p>
                    </div>

                    <div class="p-4">
                        @if(session('error'))
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('public.tracking.search.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #b8860b;">
                                    <i class="fas fa-hashtag me-1"></i>
                                    Référence du colis
                                </label>
                                <input type="text"
                                       name="reference"
                                       class="form-control form-control-lg"
                                       placeholder="Ex: YNM-DK-0001"
                                       required>
                            </div>
                            <button type="submit" class="btn btn-search btn-lg w-100">
                                <i class="fas fa-search me-2"></i>Rechercher
                            </button>
                        </form>

                        <div class="mt-4 text-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                La référence se trouve sur votre reçu d'expédition
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
