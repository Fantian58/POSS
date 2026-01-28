<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BackupReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isSuperadmin();
    }

    public function rules(): array
    {
        return [
            'mode' => 'required|in:month,range',
            'month' => 'required_if:mode,month|date_format:Y-m',
            'date_from' => 'required_if:mode,range|date',
            'date_to' => 'required_if:mode,range|date|after_or_equal:date_from',
        ];
    }

    public function messages(): array
    {
        return [
            'mode.required' => 'Mode backup wajib dipilih.',
            'mode.in' => 'Mode backup tidak valid.',
            'month.required_if' => 'Bulan wajib diisi.',
            'month.date_format' => 'Format bulan harus YYYY-MM.',
            'date_from.required_if' => 'Tanggal awal wajib diisi.',
            'date_to.required_if' => 'Tanggal akhir wajib diisi.',
            'date_to.after_or_equal' => 'Tanggal akhir harus >= tanggal awal.',
        ];
    }
}

