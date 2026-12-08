<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Support\Uploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class OrganizationSettingController extends Controller
{
    public function index(): View
    {
        $orgStructureImage = AgencyProfile::getValue(AgencyProfile::KEY_ORG_STRUCTURE_IMAGE);

        return view('admin.organization_settings.index', compact('orgStructureImage'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'org_structure_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:8192'],
            'remove_org_structure_image' => ['nullable', 'boolean'],
        ]);

        $newKey = null;
        $oldKey = null;

        try {
            $currentOrgImage = AgencyProfile::getValue(AgencyProfile::KEY_ORG_STRUCTURE_IMAGE);

            if ($request->hasFile('org_structure_image')) {
                $newKey = Uploads::store($request->file('org_structure_image'), 'agency_profiles', 'org_structure_image');
                AgencyProfile::setValue(AgencyProfile::KEY_ORG_STRUCTURE_IMAGE, $newKey);
                if ($currentOrgImage) {
                    $oldKey = $currentOrgImage;
                }
            } elseif ($request->boolean('remove_org_structure_image') && $currentOrgImage) {
                AgencyProfile::setValue(AgencyProfile::KEY_ORG_STRUCTURE_IMAGE, null);
                $oldKey = $currentOrgImage;
            }
        } catch (Throwable $exception) {
            Uploads::delete($newKey);
            throw $exception;
        }

        Uploads::delete($oldKey);

        return redirect()
            ->route('admin.organization_settings.index')
            ->with('success', 'Gambar struktur organisasi berhasil diperbarui.');
    }
}
