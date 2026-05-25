<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Section, Student, Grade, Absence, Activity};

class DatabaseSeeder extends Seeder {
    public function run(): void {

        User::create([
            'name'     => 'المدير العام',
            'email'    => 'admin@school.ma',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        $sections = [
            ['name'=>'الإعلاميات','slug'=>'informatique','color'=>'#3B82F6','icon'=>'💻','capacity'=>35,'description'=>'شعبة تكنولوجيا المعلومات','image'=>'images/informatique.jpg'],
            ['name'=>'الطبخ','slug'=>'cuisine','color'=>'#F59E0B','icon'=>'👨‍🍳','capacity'=>25,'description'=>'شعبة الطبخ','image'=>'images/cuisine.jpg'],
            ['name'=>'الحلاقة','slug'=>'coiffure','color'=>'#EC4899','icon'=>'✂️','capacity'=>20,'description'=>'شعبة الحلاقة','image'=>'images/coiffure.jpg'],
        ];
        foreach ($sections as $s) Section::create($s);

        $subjectsBySection = [
            1 => [
                'البرمجة',
                'قواعد البيانات',
                'الشبكات',
                'نظام التشغيل',
                'اللغة الفرنسية',
                'اللغة العربية',
            ],
            2 => [
                'الطبخ المغربي',
                'الطبخ الدولي',
                'التغذية',
                'النظافة والسلامة',
                'اللغة الفرنسية',
                'اللغة العربية',
            ],
            3 => [
                'تقنيات الحلاقة',
                'العناية بالشعر',
                'الصبغة',
                'مستحضرات التجميل',
                'اللغة الفرنسية',
                'اللغة العربية',
            ],
        ];

        $students = [
            ['يوسف','بنعلي','youssef@school.ma',1,'male'],
            ['فاطمة','الحسني','fatima@school.ma',1,'female'],
            ['عمر','التازي','omar@school.ma',1,'male'],
            ['خديجة','المرابط','khadija@school.ma',2,'female'],
            ['محمد','الشرقاوي','mohammed@school.ma',2,'male'],
            ['سارة','بوزيان','sara@school.ma',3,'female'],
            ['أمين','الودغيري','amine@school.ma',3,'male'],
        ];

        foreach ($students as $i => [$first,$last,$email,$secId,$gender]) {
            $user = User::create([
                'name'     => "$first $last",
                'email'    => $email,
                'password' => Hash::make('student123'),
                'role'     => 'student',
            ]);
            $student = Student::create([
                'user_id'      => $user->id,
                'section_id'   => $secId,
                'student_code' => 'STD-2024-' . str_pad($i+1,4,'0',STR_PAD_LEFT),
                'first_name'   => $first,
                'last_name'    => $last,
                'gender'       => $gender,
                'birth_date'   => '2005-01-15',
                'phone'        => '0612345678',
                'status'       => 'active',
            ]);

            $subjects = $subjectsBySection[$secId];
            foreach ($subjects as $sub) {
                Grade::create([
                    'student_id' => $student->id,
                    'subject'    => $sub,
                    'grade'      => rand(10, 19),
                    'semester'   => 'الفصل الأول',
                    'year'       => '2024-2025',
                ]);
            }

            for ($j=0; $j<rand(0,4); $j++) {
                Absence::create([
                    'student_id' => $student->id,
                    'date'       => now()->subDays(rand(1,60)),
                    'subject'    => $subjects[rand(0, count($subjects)-1)],
                    'type'       => rand(0,1) ? 'justified' : 'unjustified',
                ]);
            }
        }

        Activity::create([
            'section_id'  => 1,
            'title'       => 'زيارة ميدانية لمركز تقني',
            'description' => 'زيارة المركز التقني الجهوي للإعلاميات',
            'date'        => now()->addDays(10),
            'location'    => 'المركز التقني الجهوي',
        ]);

        Activity::create([
            'section_id'  => 2,
            'title'       => 'مسابقة الطبخ المغربي',
            'description' => 'مسابقة في الطبخ التقليدي المغربي',
            'date'        => now()->addDays(15),
            'location'    => 'مطبخ المؤسسة',
        ]);

        Activity::create([
            'section_id'  => 3,
            'title'       => 'عرض تسريحات الشعر',
            'description' => 'عرض أحدث تقنيات تصفيف الشعر',
            'date'        => now()->addDays(20),
            'location'    => 'قاعة الأنشطة',
        ]);

        Activity::create([
            'section_id'  => null,
            'title'       => 'يوم المؤسسة المفتوح',
            'description' => 'يوم مفتوح لجميع طلبة المؤسسة',
            'date'        => now()->addDays(30),
            'location'    => 'المدرج الكبير',
        ]);
    }
}