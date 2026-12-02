<?php

/*
 * Language lines: validation.
 *
 * @author abdullah
 */
return [
    'required' => 'حقل :attribute مطلوب.',
    'email' => 'أدخل بريداً إلكترونياً صحيحاً.',
    'unique' => 'قيمة :attribute مستخدمة من قبل.',
    'exists' => 'القيمة المختارة في :attribute غير موجودة.',
    'in' => 'القيمة المختارة في :attribute غير صالحة.',
    'not_in' => 'القيمة المختارة في :attribute غير صالحة.',
    'string' => 'حقل :attribute يجب أن يكون نصاً.',
    'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
    'numeric' => 'حقل :attribute يجب أن يكون رقماً.',
    'boolean' => 'قيمة :attribute غير صالحة.',
    'array' => 'قيمة :attribute غير صالحة.',
    'present' => 'حقل :attribute مطلوب.',
    'date' => 'أدخل تاريخاً صحيحاً في :attribute.',
    'regex' => 'صيغة :attribute غير صحيحة.',
    'digits' => 'حقل :attribute يجب أن يتكون من :digits أرقام.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'different' => 'يجب أن تختلف :attribute عن :other.',
    'current_password' => 'كلمة المرور الحالية غير صحيحة.',
    'file' => 'حقل :attribute يجب أن يكون ملفاً.',
    'mimes' => 'نوع الملف في :attribute غير مسموح. الأنواع المسموحة: :values.',
    'extensions' => 'امتداد الملف في :attribute غير مسموح. المسموح: :values.',
    'uploaded' => 'تعذّر رفع الملف في :attribute.',
    'between' => [
        'numeric' => 'قيمة :attribute يجب أن تكون بين :min و :max.',
        'string' => 'طول :attribute يجب أن يكون بين :min و :max حرفاً.',
    ],
    'min' => [
        'numeric' => 'قيمة :attribute يجب ألا تقل عن :min.',
        'string' => 'حقل :attribute يجب ألا يقل عن :min أحرف.',
    ],
    'max' => [
        'numeric' => 'قيمة :attribute يجب ألا تزيد على :max.',
        'string' => 'حقل :attribute يجب ألا يزيد على :max حرفاً.',
        'file' => 'حجم :attribute يجب ألا يزيد على :max كيلوبايت.',
        'array' => 'عدد عناصر :attribute يجب ألا يزيد على :max.',
    ],
    'password' => [
        'letters' => 'كلمة المرور يجب أن تحتوي على حرف.',
        'mixed' => 'كلمة المرور يجب أن تحتوي على حرف كبير وحرف صغير.',
        'numbers' => 'كلمة المرور يجب أن تحتوي على رقم.',
        'symbols' => 'كلمة المرور يجب أن تحتوي على رمز.',
    ],
    'attributes' => [
        'name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور',
        'current_password' => 'كلمة المرور الحالية', 'code' => 'الرمز', 'title' => 'العنوان',
        'slug' => 'الرابط المختصر', 'file' => 'الملف', 'blocks' => 'محتوى الصفحة',
    ],
];
