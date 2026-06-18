<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{
    // ========== COMPANY METHODS ==========
    public function createCompany(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'nit' => 'required|string|unique:comp_companies'
        ]);
        
        $company = Company::create($request->all());
        return response()->json($company, 201);
    }
    
    public function getCompanies()
    {
        $companies = Company::with('branches')->get();
        return response()->json($companies);
    }
    
    public function getCompany($id)
    {
        $company = Company::with('branches')->find($id);
        if (!$company) {
            return response()->json(['error' => 'Compañía no encontrada'], 404);
        }
        return response()->json($company);
    }
    
    public function updateCompany(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string',
            'nit' => 'sometimes|string|unique:comp_companies,nit,' . $id,
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $company = Company::find($id);
        
        if (!$company) {
            return response()->json(['error' => 'Compañía no encontrada'], 404);
        }

        $company->update($request->all());
        
        return response()->json([
            'message' => 'Compañía actualizada exitosamente',
            'company' => $company
        ]);
    }
    
    public function deleteCompany($id)
    {
        $company = Company::find($id);
        if (!$company) {
            return response()->json(['error' => 'Compañía no encontrada'], 404);
        }
        
        $company->delete();
        return response()->json(['message' => 'Compañía eliminada']);
    }
    
    // ========== BRANCH METHODS ==========
    public function createBranch(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:comp_companies,id',
            'name' => 'required|string',
            'city' => 'required|string'
        ]);
        
        $branch = Branch::create($request->all());
        return response()->json($branch, 201);
    }
    
    public function getBranches($companyId = null)
    {
        if ($companyId) {
            $branches = Branch::where('company_id', $companyId)->with('company')->get();
        } else {
            $branches = Branch::with('company')->get();
        }
        return response()->json($branches);
    }
    
    public function getBranch($id)
    {
        $branch = Branch::with('company')->find($id);
        if (!$branch) {
            return response()->json(['error' => 'Sucursal no encontrada'], 404);
        }
        return response()->json($branch);
    }
    
    public function updateBranch(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string',
            'city' => 'sometimes|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $branch = Branch::find($id);
        
        if (!$branch) {
            return response()->json(['error' => 'Sucursal no encontrada'], 404);
        }

        $branch->update($request->all());
        
        return response()->json([
            'message' => 'Sucursal actualizada exitosamente',
            'branch' => $branch
        ]);
    }
    
    public function deleteBranch($id)
    {
        $branch = Branch::find($id);
        if (!$branch) {
            return response()->json(['error' => 'Sucursal no encontrada'], 404);
        }
        
        $branch->delete();
        return response()->json(['message' => 'Sucursal eliminada']);
    }
}