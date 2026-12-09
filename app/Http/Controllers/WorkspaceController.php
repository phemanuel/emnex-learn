<?php
namespace App\Http\Controllers;

use App\Services\Authorization\WorkspaceService;
use Illuminate\Http\Request;

final class WorkspaceController extends Controller
{
    public function index(Request $request, WorkspaceService $service)
    {
        $workspaces = $service->available($request->user());
        if ($workspaces->count() === 1) {
            return redirect()->to($workspaces->first()['url']);
        }
        return view('auth.workspaces', compact('workspaces'));
    }
}
