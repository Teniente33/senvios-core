# =========================
# SENVIOS ENTERPRISE STRUCTURE
# =========================

Write-Host "Creating Senvios Enterprise Structure..."

# APP
mkdir app\Services -Force
mkdir app\Repositories -Force
mkdir app\DTOs -Force
mkdir app\Enums -Force
mkdir app\Traits -Force
mkdir app\Helpers -Force
mkdir app\Actions -Force
mkdir app\Events -Force
mkdir app\Listeners -Force
mkdir app\Jobs -Force
mkdir app\Notifications -Force
mkdir app\Policies -Force

# MODULES
mkdir app\Modules\Auth -Force
mkdir app\Modules\Users -Force
mkdir app\Modules\Roles -Force
mkdir app\Modules\Quotes -Force
mkdir app\Modules\Shipments -Force
mkdir app\Modules\Tracking -Force
mkdir app\Modules\Carriers -Force
mkdir app\Modules\rechargess -Force
mkdir app\Modules\Billing -Force
mkdir app\Modules\Branches -Force
mkdir app\Modules\Customers -Force
mkdir app\Modules\Reports -Force

# INTEGRATIONS
mkdir app\Integrations -Force
mkdir app\Integrations\FedEx -Force
mkdir app\Integrations\DHL -Force
mkdir app\Integrations\UPS -Force
mkdir app\Integrations\Estafeta -Force
mkdir app\Integrations\PaqueteExpress -Force
mkdir app\Integrations\Redpack -Force
mkdir app\Integrations\ZR -Force
mkdir app\Integrations\CopaCargo -Force

# CONTROLLERS
mkdir app\Http\Controllers\Api -Force
mkdir app\Http\Controllers\Dashboard -Force
mkdir app\Http\Controllers\Auth -Force
mkdir app\Http\Controllers\Quotes -Force
mkdir app\Http\Controllers\Shipments -Force
mkdir app\Http\Controllers\Tracking -Force
mkdir app\Http\Controllers\Carriers -Force

# REQUESTS
mkdir app\Http\Requests\Auth -Force
mkdir app\Http\Requests\Quote -Force
mkdir app\Http\Requests\Shipment -Force
mkdir app\Http\Requests\Tracking -Force

# SERVICES
mkdir app\Services\Quotes -Force
mkdir app\Services\Shipments -Force
mkdir app\Services\Tracking -Force
mkdir app\Services\Carriers -Force
mkdir app\Services\Billing -Force

# REPOSITORIES
mkdir app\Repositories\Quotes -Force
mkdir app\Repositories\Shipments -Force
mkdir app\Repositories\Tracking -Force
mkdir app\Repositories\Carriers -Force

# ROUTES
mkdir routes\api -Force
mkdir routes\web -Force

# DATABASE
mkdir database\seeders\Roles -Force
mkdir database\seeders\Permissions -Force
mkdir database\factories -Force

# RESOURCES
mkdir resources\views\layouts -Force
mkdir resources\views\components -Force
mkdir resources\views\dashboard -Force
mkdir resources\views\quotes -Force
mkdir resources\views\shipments -Force
mkdir resources\views\tracking -Force
mkdir resources\views\auth -Force
mkdir resources\views\carriers -Force

# JS
mkdir resources\js\dashboard -Force
mkdir resources\js\quotes -Force
mkdir resources\js\shipments -Force
mkdir resources\js\tracking -Force

# CSS
mkdir resources\css\components -Force
mkdir resources\css\pages -Force

# STORAGE
mkdir storage\app\public\guides -Force
mkdir storage\app\public\labels -Force
mkdir storage\app\public\tracking -Force
mkdir storage\app\public\proofs -Force
mkdir storage\app\public\uploads -Force
mkdir storage\app\public\temp -Force

# LOGS
mkdir storage\logs\carriers -Force
mkdir storage\logs\tracking -Force
mkdir storage\logs\billing -Force

# TESTS
mkdir tests\Feature\Api -Force
mkdir tests\Feature\Auth -Force
mkdir tests\Feature\Quotes -Force
mkdir tests\Feature\Shipments -Force

# DOCS
mkdir docs -Force
mkdir docs\api -Force
mkdir docs\architecture -Force
mkdir docs\database -Force
mkdir docs\tracking -Force

Write-Host ""
Write-Host "====================================="
Write-Host "SENVIOS STRUCTURE CREATED SUCCESSFULLY"
Write-Host "====================================="
