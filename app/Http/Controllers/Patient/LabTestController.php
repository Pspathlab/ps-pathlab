<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lab;
use App\Models\Test;
use App\Models\Slider;
use App\Models\Package;

class LabTestController extends Controller
{
    // Show all tests with filter options
    public function index(Request $request)
    {
        $sliders = Slider::where('page', 'tests')->where('status', 1)->get();
        $city = $request->get('city');

        $departmentsQuery = \App\Models\Department::with('subDepartments')->orderBy('name');
        if ($request->filled('department') && in_array(1, (array)$request->department)) {
            $departmentsQuery->where('id', 1);
        } else {
            $departmentsQuery->where('id', '!=', 1);
        }
        $departments = $departmentsQuery->get();

        $sampleTypes = \App\Models\Test::select('sample_type')->whereNotNull('sample_type')->where('sample_type', '!=', '')->distinct()->pluck('sample_type');
        $reportTimes = \App\Models\LabTestMapping::select('reporting_time')->whereNotNull('reporting_time')->where('reporting_time', '!=', '')->distinct()->pluck('reporting_time');
        $healthConcerns = \App\Models\HealthConcern::where('status', 1)->get();

        if ($request->filled('health_concern_name')) {
            $concern = $healthConcerns->where('name', $request->health_concern_name)->first();
            if ($concern) {
                // Merge into health_concern array so the sidebar checkbox is checked and tests are filtered
                $request->merge(['health_concern' => [$concern->id]]);
            }
        }

        $query = Test::with(['labTestMappings' => function($q) use ($city) {
            $q->where('is_public', 1)->where('is_active', 1);
            if ($city) {
                $q->whereHas('lab', function($l) use ($city) {
                    $l->whereRaw("FIND_IN_SET(?, city)", [$city])->where('status', 1)->where('booking_status', 1);
                });
            }
        }, 'labTestMappings.lab'])
        ->where('status', 1)->where('show_to_public', 1);

        $query->whereHas('labTestMappings', function($q) use ($city) {
            $q->where('is_public', 1)->where('is_active', 1);
            if ($city) {
                $q->whereHas('lab', function($l) use ($city) {
                    $l->whereRaw("FIND_IN_SET(?, city)", [$city])->where('status', 1)->where('booking_status', 1);
                });
            }
        });

        if ($request->filled('popular')) {
            $query->where('popular', 1);
        }

        if ($request->filled('department')) {
            $query->whereIn('department_id', (array)$request->department);
        } else {
            $query->where('department_id', '!=', 1);
        }

        if ($request->filled('sub_department')) {
            $query->whereIn('sub_department_id', (array)$request->sub_department);
        }

        if ($request->filled('sample_type')) {
            $query->whereIn('sample_type', (array)$request->sample_type);
        }

        if ($request->filled('report_time')) {
            $query->whereHas('labTestMappings', function($q) use ($request) {
                $q->whereIn('reporting_time', (array)$request->report_time);
            });
        }

        if ($request->filled('health_concern')) {
            $query->whereHas('healthConcerns', function($q) use ($request) {
                $q->whereIn('health_concerns.id', (array)$request->health_concern);
            });
        }

        if ($request->filled('q')) {
            $keyword = trim($request->get('q'));
            $query->where(function($q) use ($keyword) {
                $q->where('test_name', 'LIKE', "%{$keyword}%")
                  ->orWhere('multiple_test_names', 'LIKE', "%{$keyword}%");
            });
        }

        if ($request->filled('search')) {
            $keyword = trim($request->get('search'));
            $query->where(function($q) use ($keyword) {
                $q->where('test_name', 'LIKE', "%{$keyword}%")
                  ->orWhere('multiple_test_names', 'LIKE', "%{$keyword}%");
            });
        }

        if ($request->filled('letter')) {
            $letter = trim($request->get('letter'));
            $query->where('test_name', 'LIKE', "{$letter}%");
        }

        if ($request->filled('category_slug')) {
            $cat = \App\Models\Category::where('slug', $request->get('category_slug'))->first();
            if ($cat) {
                $query->where(function($q) use ($cat) {
                    $q->where('department_id', $cat->id)
                      ->orWhere('test_name', 'LIKE', "%{$cat->name}%");
                });
            }
        }

        if ($request->get('sort') === 'popularity') {
            $query->orderBy('popular', 'desc');
        }

        $tests = $query->paginate(20);

        if (in_array($request->get('sort'), ['price_low', 'price_high'])) {
            $tests->getCollection()->transform(function($test) {
                $test->lowest_price = $test->labTestMappings->min('offer_price');
                return $test;
            });
            $sorted = $tests->getCollection()->sortBy('lowest_price', SORT_REGULAR, $request->get('sort') === 'price_high');
            $tests->setCollection($sorted->values());
        } else {
            $tests->getCollection()->transform(function($test) {
                $test->lowest_price = $test->labTestMappings->min('offer_price');
                return $test;
            });
        }
       

        return view('patient.tests.index', compact('sliders', 'tests', 'departments', 'sampleTypes', 'reportTimes', 'healthConcerns'));
    }

    //Show all tests for a specific lab
    public function labTests(Lab $lab)
    {
        $tests = $lab->labTestMappings()->with('test')->where('is_active', 1)
    ->where('is_public', 1)->get()->pluck('test');
        return view('patient.tests.lab', compact('lab', 'tests'));
    }



    public function searchTests(Request $request)
    {
        $city = $request->city;
        $keyword = strtolower(trim($request->keyword ?? ''));
        $department = $request->department;

        if (!$keyword) {
            return response()->json([]);
        }

        $testsQuery = Test::where(function ($q) use ($keyword) {
            $q->where('test_name', 'LIKE', "%{$keyword}%")
              ->orWhere('multiple_test_names', 'LIKE', "%{$keyword}%");
        })
        ->when($city, function ($q) use ($city) {
            $q->whereHas('labTestMappings.lab', function ($labQuery) use ($city) {
                $labQuery->whereRaw("FIND_IN_SET(?, city)", [$city]);
            });
        })
        ->where('status', 1)
        ->where('show_to_public', 1);

        // Filter by Department:
        // If department=1 (MRI-CT and Health Scan / Radiology), search only Radiology tests
        // Otherwise on general Lab Tests page, search only Pathology tests (department != 1)
        if (!empty($department)) {
            $deptIds = is_array($department) ? $department : explode(',', (string)$department);
            if (in_array('1', $deptIds) || in_array(1, $deptIds)) {
                $testsQuery->where('department_id', 1);
            } else {
                $testsQuery->whereIn('department_id', $deptIds);
            }
        } else {
            $testsQuery->where('department_id', '!=', 1);
        }

        $tests = $testsQuery->limit(20)->get();

        $results = $tests->map(function ($test) {
            $allNames = [];

            if (is_array($test->multiple_test_names)) {
                foreach ($test->multiple_test_names as $item) {
                    if (!empty($item['name'])) {
                        $allNames[] = $item['name'];
                    }
                }
            }

            return [
                'id'   => $test->id,
                'name' => $test->test_name,
                'also_known_as' => count($allNames)
                    ? implode(', ', array_unique($allNames))
                    : null
            ];
        });

        return response()->json($results);
    }


    public function searchLabs(Request $request)
    {
        $keyword = trim($request->keyword ?? '');
        $city = $request->city;
        $department = $request->department;

        $labsQuery = Lab::query()
            ->when($city, function ($q) use ($city) {
                $q->whereRaw("FIND_IN_SET(?, city)", [$city]);
            })
            ->when($keyword, function ($q) use ($keyword) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($keyword) . '%']);
            });

        if (!empty($department)) {
            $deptIds = is_array($department) ? $department : explode(',', (string)$department);
            if (in_array('1', $deptIds) || in_array(1, $deptIds)) {
                $labsQuery->whereHas('labTestMappings.test', function ($tq) {
                    $tq->where('department_id', 1);
                });
            } else {
                $labsQuery->whereHas('labTestMappings.test', function ($tq) use ($deptIds) {
                    $tq->whereIn('department_id', $deptIds);
                });
            }
        } else {
            $labsQuery->whereHas('labTestMappings.test', function ($tq) {
                $tq->where('department_id', '!=', 1);
            });
        }

        $labs = $labsQuery->orderBy('name')
            ->limit(10)
            ->where('status', 1)
            ->where('booking_status', 1)
            ->get(['name', 'url']);

        return response()->json($labs);
    }


    public function showResults(Request $request)
    {
        $ids = array_filter(array_map('intval', explode(',', $request->items ?? '')));
        $packageIds = array_filter(array_map('intval', explode(',', $request->packages ?? '')));
        $city = $request->city;

        if (empty($ids) && empty($packageIds)) {
            return redirect()->route('tests.index');
        }

        $selectedTests = !empty($ids) ? Test::whereIn('id', $ids)->get() : collect();
        $selectedPackages = !empty($packageIds) ? Package::whereIn('id', $packageIds)->get() : collect();

        // Fetch labs query
        $labsQuery = Lab::where('status', 1)
            ->where('booking_status', 1)
            ->when($city, function ($q) use ($city) {
                $q->whereRaw("FIND_IN_SET(?, city)", [$city]);
            });

        if (!empty($ids) && !empty($packageIds)) {
            $labsQuery->where(function($q) use ($ids, $packageIds) {
                $q->whereHas('labTestMappings', function ($tq) use ($ids) {
                    $tq->whereIn('test_id', $ids)->where('is_active', 1)->where('is_public', 1);
                })->orWhereHas('packageMappings', function ($pq) use ($packageIds) {
                    $pq->whereIn('package_id', $packageIds)->where('status', 1)->where('is_public', 1);
                });
            });
        } elseif (!empty($ids)) {
            $labsQuery->whereHas('labTestMappings', function ($tq) use ($ids) {
                $tq->whereIn('test_id', $ids)->where('is_active', 1)->where('is_public', 1);
            });
        } elseif (!empty($packageIds)) {
            $labsQuery->whereHas('packageMappings', function ($pq) use ($packageIds) {
                $pq->whereIn('package_id', $packageIds)->where('status', 1)->where('is_public', 1);
            });
        }

        $labs = $labsQuery->with([
            'labTestMappings' => function ($q) use ($ids) {
                if (!empty($ids)) {
                    $q->whereIn('test_id', $ids)
                      ->where('is_active', 1)
                      ->where('is_public', 1)
                      ->with('test');
                } else {
                    $q->whereRaw('1=0');
                }
            },
            'packageMappings' => function ($q) use ($packageIds) {
                if (!empty($packageIds)) {
                    $q->whereIn('package_id', $packageIds)
                      ->where('status', 1)
                      ->where('is_public', 1)
                      ->with('package');
                } else {
                    $q->whereRaw('1=0');
                }
            },
            'labTimings'
        ])->get();

        // If no labs match with city filter, try fallback without strict city filter
        if ($labs->isEmpty() && $city) {
            $fallbackQuery = Lab::where('status', 1)
                ->where('booking_status', 1);

            if (!empty($ids) && !empty($packageIds)) {
                $fallbackQuery->where(function($q) use ($ids, $packageIds) {
                    $q->whereHas('labTestMappings', function ($tq) use ($ids) {
                        $tq->whereIn('test_id', $ids)->where('is_active', 1)->where('is_public', 1);
                    })->orWhereHas('packageMappings', function ($pq) use ($packageIds) {
                        $pq->whereIn('package_id', $packageIds)->where('status', 1)->where('is_public', 1);
                    });
                });
            } elseif (!empty($ids)) {
                $fallbackQuery->whereHas('labTestMappings', function ($tq) use ($ids) {
                    $tq->whereIn('test_id', $ids)->where('is_active', 1)->where('is_public', 1);
                });
            } elseif (!empty($packageIds)) {
                $fallbackQuery->whereHas('packageMappings', function ($pq) use ($packageIds) {
                    $pq->whereIn('package_id', $packageIds)->where('status', 1)->where('is_public', 1);
                });
            }

            $labs = $fallbackQuery->with([
                'labTestMappings' => function ($q) use ($ids) {
                    if (!empty($ids)) {
                        $q->whereIn('test_id', $ids)
                          ->where('is_active', 1)
                          ->where('is_public', 1)
                          ->with('test');
                    } else {
                        $q->whereRaw('1=0');
                    }
                },
                'packageMappings' => function ($q) use ($packageIds) {
                    if (!empty($packageIds)) {
                        $q->whereIn('package_id', $packageIds)
                          ->where('status', 1)
                          ->where('is_public', 1)
                          ->with('package');
                    } else {
                        $q->whereRaw('1=0');
                    }
                },
                'labTimings'
            ])->get();
        }

        return view('patient.tests.results', compact('selectedTests', 'selectedPackages', 'labs'));
    }

    public function homeSearch(Request $request)
    {
        $items        = trim($request->items ?? '');
        $testParam    = trim($request->test_ids ?? $request->test_id ?? '');
        $packageParam = trim($request->packages ?? $request->package_id ?? '');
        $city         = $request->city;

        // Clean city if empty or placeholder
        if (empty($city) || in_array(strtolower($city), ['null', 'undefined', 'all', 'select city'])) {
            $city = null;
        }

        $selectedTests = collect();
        $selectedPackages = collect();

        // 1. Process explicit test_ids parameter if provided
        if (!empty($testParam)) {
            $tIds = array_filter(array_map('trim', explode(',', $testParam)));
            $selectedTests = Test::where('status', 1)
                ->where('show_to_public', 1)
                ->whereIn('id', $tIds)
                ->get();
        }

        // 2. Process explicit packages parameter if provided
        if (!empty($packageParam)) {
            $pkgIdentifiers = array_filter(array_map('trim', explode(',', $packageParam)));
            $numericPkgIds = array_filter($pkgIdentifiers, 'is_numeric');
            $stringPkgNames = array_filter($pkgIdentifiers, fn($v) => !is_numeric($v));

            $selectedPackages = Package::where('status', 1)
                ->where('is_public', 1)
                ->where(function ($q) use ($numericPkgIds, $stringPkgNames) {
                    if (!empty($numericPkgIds)) {
                        $q->orWhereIn('id', $numericPkgIds);
                    }
                    if (!empty($stringPkgNames)) {
                        foreach ($stringPkgNames as $pName) {
                            $q->orWhere('package_name', 'LIKE', "%{$pName}%");
                        }
                    }
                })
                ->get();
        }

        // 2. Process items parameter (tests or package names)
        if (!empty($items)) {
            $names = array_filter(array_map('trim', explode(',', $items)));
            $numericIds = array_filter($names, 'is_numeric');

            // 2a. Try exact match on tests (by id or test_name)
            $selectedTests = Test::where('status', 1)
                ->where('show_to_public', 1)
                ->where(function ($q) use ($numericIds, $names) {
                    if (!empty($numericIds)) {
                        $q->orWhereIn('id', $numericIds);
                    }
                    $q->orWhereIn('test_name', $names);
                })
                ->get();

            // 2b. Partial search on tests
            if ($selectedTests->isEmpty()) {
                $selectedTests = Test::where(function ($q) use ($names) {
                    foreach ($names as $name) {
                        if (!empty($name)) {
                            $q->orWhere('test_name', 'LIKE', "%{$name}%")
                              ->orWhere('multiple_test_names', 'LIKE', "%{$name}%")
                              ->orWhere('test_description', 'LIKE', "%{$name}%")
                              ->orWhereHas('healthConcerns', function ($hq) use ($name) {
                                  $hq->where('name', 'LIKE', "%{$name}%");
                              });

                            // Also search by meaningful words (e.g. "Diabetes Screening" -> "Diabetes")
                            $words = array_filter(explode(' ', $name), fn($w) => strlen($w) >= 3 && !in_array(strtolower($w), ['test', 'tests', 'profile', 'screening', 'scan']));
                            foreach ($words as $word) {
                                $q->orWhere('test_name', 'LIKE', "%{$word}%")
                                  ->orWhere('multiple_test_names', 'LIKE', "%{$word}%")
                                  ->orWhereHas('healthConcerns', function ($hq) use ($word) {
                                      $hq->where('name', 'LIKE', "%{$word}%");
                                  });
                            }
                        }
                    }
                })
                ->where('status', 1)
                ->where('show_to_public', 1)
                ->take(15)
                ->get();
            }

            // 2c. If no test found and no selected packages yet, check if items matched a package
            if ($selectedTests->isEmpty() && $selectedPackages->isEmpty()) {
                $matchedPackage = Package::where(function ($q) use ($names) {
                    foreach ($names as $name) {
                        if (!empty($name)) {
                            $q->orWhere('package_name', 'LIKE', "%{$name}%");
                        }
                    }
                })
                ->where('status', 1)
                ->where('is_public', 1)
                ->first();

                if ($matchedPackage) {
                    $selectedPackages = collect([$matchedPackage]);
                }
            }
        }

        // 3. Fallback to popular tests so user is always presented with the results view if nothing matched
        if ($selectedTests->isEmpty() && $selectedPackages->isEmpty()) {
            $selectedTests = Test::where('popular', 1)
                ->where('status', 1)
                ->where('show_to_public', 1)
                ->take(5)
                ->get();
        }

        $testIds = $selectedTests->pluck('id')->toArray();
        $packageIds = $selectedPackages->pluck('id')->toArray();

        // Labs query
        $labsQuery = Lab::where('status', 1)
            ->where('booking_status', 1)
            ->when($city, function ($q) use ($city) {
                $q->whereRaw("FIND_IN_SET(?, city)", [$city]);
            });

        if (!empty($testIds) && !empty($packageIds)) {
            $labsQuery->where(function($q) use ($testIds, $packageIds) {
                $q->whereHas('labTestMappings', function ($tq) use ($testIds) {
                    $tq->whereIn('test_id', $testIds)->where('is_active', 1)->where('is_public', 1);
                })->orWhereHas('packageMappings', function ($pq) use ($packageIds) {
                    $pq->whereIn('package_id', $packageIds)->where('status', 1)->where('is_public', 1);
                });
            });
        } elseif (!empty($testIds)) {
            $labsQuery->whereHas('labTestMappings', function ($tq) use ($testIds) {
                $tq->whereIn('test_id', $testIds)->where('is_active', 1)->where('is_public', 1);
            });
        } elseif (!empty($packageIds)) {
            $labsQuery->whereHas('packageMappings', function ($pq) use ($packageIds) {
                $pq->whereIn('package_id', $packageIds)->where('status', 1)->where('is_public', 1);
            });
        }

        $labs = $labsQuery->with([
            'labTestMappings' => function ($q) use ($testIds) {
                if (!empty($testIds)) {
                    $q->whereIn('test_id', $testIds)
                      ->where('is_active', 1)
                      ->where('is_public', 1)
                      ->with('test');
                } else {
                    $q->whereRaw('1=0');
                }
            },
            'packageMappings' => function ($q) use ($packageIds) {
                if (!empty($packageIds)) {
                    $q->whereIn('package_id', $packageIds)
                      ->where('status', 1)
                      ->where('is_public', 1)
                      ->with('package');
                } else {
                    $q->whereRaw('1=0');
                }
            },
            'labTimings'
        ])->get();

        // If no labs match with city filter, try fallback without strict city filter
        if ($labs->isEmpty() && $city) {
            $fallbackQuery = Lab::where('status', 1)
                ->where('booking_status', 1);

            if (!empty($testIds) && !empty($packageIds)) {
                $fallbackQuery->where(function($q) use ($testIds, $packageIds) {
                    $q->whereHas('labTestMappings', function ($tq) use ($testIds) {
                        $tq->whereIn('test_id', $testIds)->where('is_active', 1)->where('is_public', 1);
                    })->orWhereHas('packageMappings', function ($pq) use ($packageIds) {
                        $pq->whereIn('package_id', $packageIds)->where('status', 1)->where('is_public', 1);
                    });
                });
            } elseif (!empty($testIds)) {
                $fallbackQuery->whereHas('labTestMappings', function ($tq) use ($testIds) {
                    $tq->whereIn('test_id', $testIds)->where('is_active', 1)->where('is_public', 1);
                });
            } elseif (!empty($packageIds)) {
                $fallbackQuery->whereHas('packageMappings', function ($pq) use ($packageIds) {
                    $pq->whereIn('package_id', $packageIds)->where('status', 1)->where('is_public', 1);
                });
            }

            $labs = $fallbackQuery->with([
                'labTestMappings' => function ($q) use ($testIds) {
                    if (!empty($testIds)) {
                        $q->whereIn('test_id', $testIds)
                          ->where('is_active', 1)
                          ->where('is_public', 1)
                          ->with('test');
                    } else {
                        $q->whereRaw('1=0');
                    }
                },
                'packageMappings' => function ($q) use ($packageIds) {
                    if (!empty($packageIds)) {
                        $q->whereIn('package_id', $packageIds)
                          ->where('status', 1)
                          ->where('is_public', 1)
                          ->with('package');
                    } else {
                        $q->whereRaw('1=0');
                    }
                },
                'labTimings'
            ])->get();
        }

        return view('patient.tests.results', compact(
            'selectedTests',
            'selectedPackages',
            'labs'
        ));
    }


    public function searchSuggestions(Request $request)
    {
        try {
            $keyword = trim(strtolower($request->keyword ?? ''));
            $city = trim($request->city ?? '');

            // Sanitize city if null, undefined, empty, or placeholder
            if (empty($city) || in_array(strtolower($city), ['null', 'undefined', 'all', 'select city'])) {
                $city = null;
            }

            if (!$keyword || strlen($keyword) < 1) {
                return response()->json([
                    'tests' => [],
                    'packages' => [],
                    'labs' => [],
                    'categories' => [],
                ]);
            }

            /* ---------------- TESTS ---------------- */
            $testsQuery = Test::where('status', 1)
                ->where('show_to_public', 1)
                ->where(function ($q) use ($keyword) {
                    $q->where('test_name', 'LIKE', "%{$keyword}%")
                      ->orWhere('test_code', 'LIKE', "%{$keyword}%")
                      ->orWhere('multiple_test_names', 'LIKE', "%{$keyword}%")
                      ->orWhere('test_description', 'LIKE', "%{$keyword}%");
                });

            // Try with city filter first
            $tests = (clone $testsQuery)
                ->when($city, function ($q) use ($city) {
                    $q->whereHas('labTestMappings.lab', function ($lab) use ($city) {
                        $lab->whereRaw('LOWER(city) LIKE ?', ['%' . strtolower($city) . '%'])
                            ->orWhereRaw('FIND_IN_SET(?, city)', [$city]);
                    });
                })
                ->take(8)
                ->get();

            // Fallback without city if 0 matches so suggestions always show
            if ($tests->isEmpty() && $city) {
                $tests = (clone $testsQuery)->take(8)->get();
            }

            $tests = $tests->map(function ($t) {
                $aliases = [];
                $multipleNames = is_string($t->multiple_test_names) ? json_decode($t->multiple_test_names, true) : $t->multiple_test_names;
                if (!empty($multipleNames) && is_array($multipleNames)) {
                    foreach ($multipleNames as $item) {
                        if (is_array($item) && !empty($item['name'])) {
                            $aliases[] = $item['name'];
                        } elseif (is_string($item) && !empty($item)) {
                            $aliases[] = $item;
                        }
                    }
                }

                $paramCount = 0;
                if (!empty($t->including_parameter)) {
                    $params = is_string($t->including_parameter) ? json_decode($t->including_parameter, true) : $t->including_parameter;
                    $paramCount = is_array($params) ? count($params) : 0;
                }

                return [
                    'id'         => $t->id,
                    'type'       => 'test',
                    'label'      => $t->test_name,
                    'code'       => $t->test_code,
                    'hint'       => count($aliases)
                        ? 'Also known as: ' . implode(', ', array_unique($aliases))
                        : ($t->sample_type ? 'Sample: ' . $t->sample_type : null),
                    'parameters' => $paramCount,
                    'url'        => route('home.search', ['test_ids' => $t->id, 'items' => $t->test_name]),
                ];
            });

            /* ---------------- PACKAGES ---------------- */
            $packagesQuery = Package::where('status', 1)
                ->where('is_public', 1)
                ->where(function ($q) use ($keyword) {
                    $q->where('package_name', 'LIKE', "%{$keyword}%")
                      ->orWhere('package_code', 'LIKE', "%{$keyword}%")
                      ->orWhere('description', 'LIKE', "%{$keyword}%");
                });

            $packages = (clone $packagesQuery)
                ->when($city, function ($q) use ($city) {
                    $q->whereHas('packageMappings.lab', function ($lab) use ($city) {
                        $lab->whereRaw('LOWER(city) LIKE ?', ['%' . strtolower($city) . '%'])
                            ->orWhereRaw('FIND_IN_SET(?, city)', [$city]);
                    });
                })
                ->take(6)
                ->get();

            if ($packages->isEmpty() && $city) {
                $packages = (clone $packagesQuery)->take(6)->get();
            }

            $packages = $packages->map(function ($p) {
                $totalParams = $p->total_parameter ?? 0;
                if (!$totalParams && !empty($p->test_ids)) {
                    $testIds = is_string($p->test_ids) ? json_decode($p->test_ids, true) : $p->test_ids;
                    $totalParams = is_array($testIds) ? count($testIds) : 0;
                }

                return [
                    'id'          => $p->id,
                    'type'        => 'package',
                    'label'       => $p->package_name,
                    'code'        => $p->package_code,
                    'offer_price' => $p->offer_price,
                    'mrp_price'   => $p->mrp_price,
                    'parameters'  => $totalParams,
                    'url'         => route('home.search', ['packages' => $p->id, 'items' => $p->package_name]),
                    'details_url' => route('package.details', $p->id),
                ];
            });

            /* ---------------- LABS ---------------- */
            $labsQuery = Lab::where('status', 1)
                ->where('booking_status', 1)
                ->where(function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', "%{$keyword}%");
                });

            $labs = (clone $labsQuery)
                ->when($city, function ($q) use ($city) {
                    $q->where(function ($lq) use ($city) {
                        $lq->whereRaw('LOWER(city) LIKE ?', ['%' . strtolower($city) . '%'])
                           ->orWhereRaw('FIND_IN_SET(?, city)', [$city]);
                    });
                })
                ->take(6)
                ->get();

            if ($labs->isEmpty() && $city) {
                $labs = (clone $labsQuery)->take(6)->get();
            }

            $labs = $labs->map(fn ($l) => [
                'type'  => 'lab',
                'label' => $l->name,
                'url'   => url('lab/' . $l->url)
            ]);

            /* ---------------- CATEGORIES / HEALTH CONCERNS ---------------- */
            $categories = collect();

            try {
                $packageCategories = \App\Models\PackageCategory::where('status', 1)
                    ->where('is_public', 1)
                    ->where('category_name', 'LIKE', "%{$keyword}%")
                    ->take(5)
                    ->get()
                    ->map(fn ($c) => [
                        'type'  => 'category',
                        'label' => $c->category_name,
                        'url'   => route('packages.index') . '?category[]=' . $c->id,
                    ]);
                $categories = $categories->concat($packageCategories);
            } catch (\Throwable $e) {}

            try {
                $healthConcerns = \App\Models\HealthConcern::where('status', 1)
                    ->where('name', 'LIKE', "%{$keyword}%")
                    ->take(5)
                    ->get()
                    ->map(fn ($c) => [
                        'type'  => 'category',
                        'label' => $c->name,
                        'url'   => route('tests.index') . '?concern=' . urlencode($c->name),
                    ]);
                $categories = $categories->concat($healthConcerns);
            } catch (\Throwable $e) {}

            return response()->json([
                'tests' => $tests,
                'packages' => $packages,
                'labs' => $labs,
                'categories' => $categories,
            ]);
        } catch (\Throwable $e) {
            \Log::error("Search suggestions error: " . $e->getMessage());
            return response()->json([
                'tests' => [],
                'packages' => [],
                'labs' => [],
                'categories' => [],
            ]);
        }
    }
}
