<?php

namespace App\Http\Controllers;

use App\Models\SwaggerApp;
use App\Models\SwaggerRemotePanel;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application as ContractsFoundationApplication;
use Illuminate\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Class SwaggerController
 * @package App\Http\Controllers
 *
 * March 02, 2024
 */
class SwaggerController extends Controller
{

    /**
     * @return ContractsFoundationApplication|Factory|View|Application
     * @throws AuthorizationException
     *
     * March 02, 2024
     */
    public function app(): Application|View|Factory|ContractsFoundationApplication
    {
        // Check authorization
        $this->authorize('access', SwaggerApp::class);

        return view('swagger/app', []);
    }

    /**
     * @return ContractsFoundationApplication|Factory|View|Application
     * @throws AuthorizationException
     *
     * March 02, 2024
     */
    public function remotePanel(): Application|View|Factory|ContractsFoundationApplication
    {
        // Check authorization
        $this->authorize('access', SwaggerRemotePanel::class);

        return view('swagger/remote-panel', []);
    }

    /**
     * @return StreamedResponse
     * @throws AuthorizationException
     *
     * March 02, 2024
     */
    public function appYaml(): StreamedResponse
    {
        // Check authorization
        $this->authorize('access', SwaggerApp::class);

        return Storage::download('swagger/app-api.yaml');
    }

    /**
     * @return StreamedResponse
     * @throws AuthorizationException
     *
     * March 02, 2024
     */
    public function remotePanelYaml(): StreamedResponse
    {
        // Check authorization
        $this->authorize('access', SwaggerRemotePanel::class);

        return Storage::download('swagger/remote-panel-api.yaml');
    }
}
