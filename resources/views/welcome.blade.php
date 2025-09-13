<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Calculator</title>
    <!-- Tailwind CSS CDN for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Cookie Consent Styles */
        .cookie-consent {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            transform: translateY(100%);
            transition: transform 0.3s ease-in-out;
        }

        .cookie-consent.show {
            transform: translateY(0);
        }

        .cookie-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .cookie-text {
            flex: 1;
            min-width: 300px;
        }

        .cookie-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .cookie-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .cookie-btn-accept {
            background: #10b981;
            color: white;
        }

        .cookie-btn-accept:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .cookie-btn-decline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .cookie-btn-decline:hover {
            background: white;
            color: #667eea;
        }

        .cookie-btn-settings {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .cookie-btn-settings:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .cookie-settings {
            display: none;
            margin-top: 20px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .cookie-settings.show {
            display: block;
        }

        .cookie-setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .cookie-setting-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .toggle-switch {
            position: relative;
            width: 50px;
            height: 24px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .toggle-switch.active {
            background: #10b981;
        }

        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }

        .toggle-switch.active::after {
            transform: translateX(26px);
        }

        @media (max-width: 768px) {
            .cookie-content {
                flex-direction: column;
                text-align: center;
            }

            .cookie-buttons {
                justify-content: center;
            }

            .cookie-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
        }

        /* Mobile-specific improvements */
        @media (max-width: 640px) {
            .input-field {
                padding: 12px 8px 12px 32px !important;
                font-size: 16px !important;
                /* Prevents zoom on iOS */
            }

            .input-icon {
                width: 16px !important;
                height: 16px !important;
            }

            .form-label {
                font-size: 14px !important;
                margin-bottom: 6px !important;
            }

            .radio-option {
                padding: 12px 8px !important;
                font-size: 14px !important;
            }

            .radio-option span {
                margin-left: 8px !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gray-100 font-sans text-gray-800">

    <div class="bg-white w-full border-t-8 border-indigo-500">
        <header class="text-center py-12 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
            <div class="px-6">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4">Financial Calculator</h1>
                <p class="text-lg md:text-xl mb-6">Comprehensive financial planning and calculation tools for all
                    your needs</p>
                <div
                    class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-4 lg:space-x-8 text-base lg:text-lg">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z">
                            </path>
                        </svg>
                        <span>Loan Calculations</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>Tax Planning</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z">
                            </path>
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>Salary Analysis</span>
                    </div>

                </div>

            </div>

        </header>

        <div class="max-w-[1200px] mx-auto">

            <main class="px-4 sm:px-6 py-8">
                <!-- Calculator Section -->
                <section class="mb-16">
                    <div class="text-center mb-12">
                        <p class="text-lg md:text-xl text-gray-600 max-w-3xl mx-auto">Choose your calculation type and
                            get instant, accurate results with detailed breakdowns and professional insights.</p>
                    </div>

                    <!-- Input Form Section -->
                    <div class="max-w-4xl mx-auto">
                        <div class="bg-white rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8 border border-gray-200 mb-8">
                            <h3 class="text-xl md:text-2xl font-bold text-gray-700 mb-6">Calculation Input</h3>
                            <div
                                class="p-4 sm:p-6 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl shadow-inner mb-6">
                                <h4 class="text-lg font-semibold mb-4 text-indigo-800">Select Calculation Type</h4>
                                <div id="loan-type-selector" class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
                                    <label
                                        class="radio-option inline-flex items-center p-2 sm:p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow cursor-pointer">
                                        <input type="radio" name="loanType" value="Home Loan" checked
                                            class="form-radio text-indigo-600 h-4 w-4 sm:h-5 sm:w-5" />
                                        <span class="ml-2 sm:ml-3 font-medium text-sm sm:text-base">🏠 Home Loan</span>
                                    </label>
                                    <label
                                        class="radio-option inline-flex items-center p-2 sm:p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow cursor-pointer">
                                        <input type="radio" name="loanType" value="Car Loan"
                                            class="form-radio text-indigo-600 h-4 w-4 sm:h-5 sm:w-5" />
                                        <span class="ml-2 sm:ml-3 font-medium text-sm sm:text-base">🚗 Car Loan</span>
                                    </label>
                                    <label
                                        class="radio-option inline-flex items-center p-2 sm:p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow cursor-pointer">
                                        <input type="radio" name="loanType" value="Tax Calculation"
                                            class="form-radio text-indigo-600 h-4 w-4 sm:h-5 sm:w-5" />
                                        <span class="ml-2 sm:ml-3 font-medium text-sm sm:text-base">📊 Tax
                                            Calculation</span>
                                    </label>
                                    <label
                                        class="radio-option inline-flex items-center p-2 sm:p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow cursor-pointer">
                                        <input type="radio" name="loanType" value="Salary Calculation"
                                            class="form-radio text-indigo-600 h-4 w-4 sm:h-5 sm:w-5" />
                                        <span class="ml-2 sm:ml-3 font-medium text-sm sm:text-base">💰 Salary
                                            Calculation</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Render fields dynamically based on loan type -->
                            <div id="input-fields-container"
                                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">
                                <!-- Initial Home Loan fields will be rendered here by JS -->
                            </div>

                            <div class="flex justify-center">
                                <button id="calculate-btn"
                                    class="w-full sm:w-auto px-8 sm:px-12 py-3 sm:py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-full shadow-lg hover:from-indigo-700 hover:to-purple-700 transition-all transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-indigo-300 text-base sm:text-lg">
                                    🧮 Calculate Now
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Results Display Section -->
                    <div class="max-w-4xl mx-auto">
                        <div id="results-section" class="hidden">
                            <!-- Results will be rendered here by JS -->
                        </div>
                    </div>
                </section>

                <!-- Field Descriptions Section -->
                <section class="mb-16">
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-4 sm:p-6 lg:p-8 shadow-lg">
                        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 text-center">Field Descriptions &
                            Guidelines</h3>
                        <div id="field-descriptions" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Field descriptions will be rendered here by JS -->
                        </div>
                    </div>
                </section>

                <!-- Comprehensive Financial Education Section -->
                <section class="mb-16">
                    <div class="text-center mb-12">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Complete Financial Planning Guide
                        </h2>
                        <p class="text-lg md:text-xl text-gray-600 max-w-3xl mx-auto">Master your finances with our
                            comprehensive guide
                            covering loans, taxes, and salary planning.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mb-12">
                        <!-- Home Loans Section -->
                        <div class="bg-white rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8 border border-gray-200">
                            <div class="text-center mb-6">
                                <div
                                    class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-800">Home Loans</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="p-4 bg-indigo-50 rounded-lg">
                                    <h4 class="font-semibold text-indigo-800 mb-2">Mortgage Payment Formula</h4>
                                    <p class="text-sm text-gray-700">M = P [r(1+r)^n] / [(1+r)^n - 1]</p>
                                    <p class="text-xs text-gray-600 mt-1">Where M = Monthly payment, P = Principal, r =
                                        Monthly rate, n = Number of payments</p>
                                </div>
                                <div class="space-y-2">
                                    <h4 class="font-semibold text-gray-800">Key Factors:</h4>
                                    <ul class="text-sm text-gray-600 space-y-1">
                                        <li>• Down payment (typically 20% recommended)</li>
                                        <li>• Interest rate and loan term</li>
                                        <li>• Property taxes and insurance</li>
                                        <li>• PMI for loans under 20% down</li>
                                        <li>• HOA fees if applicable</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Car Loans Section -->
                        <div class="bg-white rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8 border border-gray-200">
                            <div class="text-center mb-6">
                                <div
                                    class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z">
                                        </path>
                                        <path
                                            d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-800">Car Loans</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-semibold text-green-800 mb-2">Auto Loan Considerations</h4>
                                    <p class="text-sm text-gray-700">Similar formula to mortgages but with shorter
                                        terms
                                    </p>
                                    <p class="text-xs text-gray-600 mt-1">Typically 3-7 years with higher interest
                                        rates
                                    </p>
                                </div>
                                <div class="space-y-2">
                                    <h4 class="font-semibold text-gray-800">Important Factors:</h4>
                                    <ul class="text-sm text-gray-600 space-y-1">
                                        <li>• Vehicle depreciation (cars lose value quickly)</li>
                                        <li>• Down payment reduces monthly payments</li>
                                        <li>• Credit score affects interest rates</li>
                                        <li>• Sales tax and registration fees</li>
                                        <li>• Insurance costs (required for loans)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Tax Planning Section -->
                        <div class="bg-white rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8 border border-gray-200">
                            <div class="text-center mb-6">
                                <div
                                    class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-800">Tax Planning</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="p-4 bg-purple-50 rounded-lg">
                                    <h4 class="font-semibold text-purple-800 mb-2">2024 Tax Brackets</h4>
                                    <p class="text-sm text-gray-700">Progressive tax system</p>
                                    <p class="text-xs text-gray-600 mt-1">10% to 37% based on income</p>
                                </div>
                                <div class="space-y-2">
                                    <h4 class="font-semibold text-gray-800">Tax Strategies:</h4>
                                    <ul class="text-sm text-gray-600 space-y-1">
                                        <li>• Maximize deductions and credits</li>
                                        <li>• Contribute to retirement accounts</li>
                                        <li>• Itemize vs. standard deduction</li>
                                        <li>• Tax-loss harvesting</li>
                                        <li>• Charitable contributions</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Mathematical Formulas Section -->
                <section class="mb-16">
                    <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-2xl p-4 sm:p-6 lg:p-8 shadow-lg">
                        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-8 text-center">Mathematical Formulas
                            & Calculations
                        </h3>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                            <div class="space-y-6">
                                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
                                    <h4 class="text-xl font-bold text-indigo-800 mb-4">Loan Payment Formula</h4>
                                    <div class="bg-gray-100 p-4 rounded-lg mb-4">
                                        <code class="text-lg font-mono">M = P × [r(1+r)^n] / [(1+r)^n - 1]</code>
                                    </div>
                                    <div class="space-y-2 text-sm">
                                        <p><strong>M</strong> = Monthly payment</p>
                                        <p><strong>P</strong> = Principal loan amount</p>
                                        <p><strong>r</strong> = Monthly interest rate (annual rate ÷ 12)</p>
                                        <p><strong>n</strong> = Total number of payments (years × 12)</p>
                                    </div>
                                </div>

                                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
                                    <h4 class="text-xl font-bold text-green-800 mb-4">Tax Calculation</h4>
                                    <div class="bg-gray-100 p-4 rounded-lg mb-4">
                                        <code class="text-lg font-mono">Tax = (Income - Deductions) × Rate -
                                            Credits</code>
                                    </div>
                                    <div class="space-y-2 text-sm">
                                        <p><strong>Income</strong> = Gross annual income</p>
                                        <p><strong>Deductions</strong> = Standard or itemized deductions</p>
                                        <p><strong>Rate</strong> = Progressive tax brackets</p>
                                        <p><strong>Credits</strong> = Direct tax reductions</p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-6">
                                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
                                    <h4 class="text-xl font-bold text-purple-800 mb-4">Salary Calculation</h4>
                                    <div class="bg-gray-100 p-4 rounded-lg mb-4">
                                        <code class="text-lg font-mono">Net = Gross - (Federal + SS + Medicare)</code>
                                    </div>
                                    <div class="space-y-2 text-sm">
                                        <p><strong>Gross</strong> = Annual salary before deductions</p>
                                        <p><strong>Federal</strong> = Income tax withholding</p>
                                        <p><strong>SS</strong> = Social Security (6.2% up to $160,200)</p>
                                        <p><strong>Medicare</strong> = Medicare tax (1.45% + 0.9% for high earners)</p>
                                    </div>
                                </div>

                                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
                                    <h4 class="text-xl font-bold text-blue-800 mb-4">Loan-to-Value Ratio</h4>
                                    <div class="bg-gray-100 p-4 rounded-lg mb-4">
                                        <code class="text-lg font-mono">LTV = (Loan Amount ÷ Property Value) ×
                                            100</code>
                                    </div>
                                    <div class="space-y-2 text-sm">
                                        <p><strong>LTV</strong> = Loan-to-value percentage</p>
                                        <p><strong>Lower LTV</strong> = Better loan terms</p>
                                        <p><strong>20% down</strong> = 80% LTV (no PMI)</p>
                                        <p><strong>Higher LTV</strong> = May require PMI</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Financial Tips Section -->
                <section class="mb-16">
                    <div class="text-center mb-12">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Financial Tips & Strategies</h2>
                        <p class="text-lg md:text-xl text-gray-600 max-w-3xl mx-auto">Expert advice to help you make
                            smarter financial
                            decisions.</p>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                        <div
                            class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-4 sm:p-6 lg:p-8 shadow-lg">
                            <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-6">Smart Budgeting</h3>
                            <div class="space-y-4">
                                <div class="bg-white p-4 rounded-lg shadow-sm">
                                    <h4 class="font-semibold text-green-800 mb-2">50/30/20 Rule</h4>
                                    <p class="text-sm text-gray-700">50% needs, 30% wants, 20% savings and debt
                                        repayment
                                    </p>
                                </div>
                                <div class="bg-white p-4 rounded-lg shadow-sm">
                                    <h4 class="font-semibold text-green-800 mb-2">Emergency Fund</h4>
                                    <p class="text-sm text-gray-700">Save 3-6 months of expenses for unexpected
                                        situations
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-4 sm:p-6 lg:p-8 shadow-lg">
                            <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-6">Investment Planning</h3>
                            <div class="space-y-4">
                                <div class="bg-white p-4 rounded-lg shadow-sm">
                                    <h4 class="font-semibold text-blue-800 mb-2">Dollar-Cost Averaging</h4>
                                    <p class="text-sm text-gray-700">Invest fixed amounts regularly regardless of
                                        market
                                        conditions</p>
                                </div>
                                <div class="bg-white p-4 rounded-lg shadow-sm">
                                    <h4 class="font-semibold text-blue-800 mb-2">Diversification</h4>
                                    <p class="text-sm text-gray-700">Spread investments across different asset classes
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- FAQs Section -->
                <section class="mb-16">
                    <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-2xl p-4 sm:p-6 lg:p-8 shadow-lg">
                        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-8 text-center">Frequently Asked
                            Questions</h3>
                        <div id="faq-container" class="space-y-4">
                            <!-- FAQs will be rendered here by JS -->
                        </div>
                    </div>
                </section>
            </main>
        </div>

        <!-- Conclusion Section -->
        <section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-12 lg:py-16">
            <div class="px-4 sm:px-6 text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Take Control of Your Finances?</h2>
                <p class="text-lg md:text-xl mb-8 max-w-3xl mx-auto">
                    Our comprehensive financial calculator provides you with the tools and insights needed to make
                    informed decisions about loans, taxes, and salary planning. Start planning your financial future
                    today!
                </p>
                                 <div class="flex flex-row justify-center items-center space-x-4 sm:space-x-6">
                     <div class="bg-white bg-opacity-20 rounded-lg p-4 text-center">
                         <div class="text-2xl font-bold">4</div>
                         <div class="text-sm">Types</div>
                     </div>
                     <div class="bg-white bg-opacity-20 rounded-lg p-4 text-center">
                         <div class="text-2xl font-bold">100%</div>
                         <div class="text-sm">Free to Use</div>
                     </div>
                     <div class="bg-white bg-opacity-20 rounded-lg p-4 text-center">
                         <div class="text-2xl font-bold">24/7</div>
                         <div class="text-sm">Available</div>
                     </div>
                 </div>
            </div>
        </section>

        <!-- Disclaimer -->
        <section class="bg-gray-100 py-8">
            <div class="px-4 sm:px-6">
                <div class="bg-white rounded-lg p-4 sm:p-6 shadow-sm border-l-4 border-yellow-400">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">⚠️ Important Disclaimer</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        <strong>The calculations provided are estimates only and do not constitute financial advice or a
                            loan commitment.</strong>
                        All values are for illustrative purposes and do not account for all potential fees, taxes, or
                        factors that may affect your actual payments or tax liability.
                        Interest rates, tax laws, and loan terms can change frequently. Please consult with a qualified
                        financial professional, tax advisor, or lender for personalized advice and current rates.
                    </p>
                </div>
            </div>
        </section>
    </div>

    <!-- Cookie Consent Banner -->
    <div id="cookie-consent" class="cookie-consent">
        <div class="cookie-content">
            <div class="cookie-text">
                <h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600;">🍪 Cookie Consent</h3>
                <p style="margin: 0; font-size: 14px; line-height: 1.5; opacity: 0.9;">
                    We use cookies to enhance your experience, analyze site traffic, and personalize content.
                    By clicking "Accept All", you consent to our use of cookies. You can customize your preferences or
                    learn more in our privacy policy.
                </p>

                <div id="cookie-settings" class="cookie-settings">
                    <h4 style="margin: 0 0 15px 0; font-size: 16px;">Cookie Preferences</h4>

                    <div class="cookie-setting-item">
                        <div>
                            <strong>Essential Cookies</strong>
                            <p style="margin: 5px 0 0 0; font-size: 12px; opacity: 0.8;">Required for basic website
                                functionality</p>
                        </div>
                        <div class="toggle-switch active" data-cookie="essential">
                        </div>
                    </div>

                    <div class="cookie-setting-item">
                        <div>
                            <strong>Analytics Cookies</strong>
                            <p style="margin: 5px 0 0 0; font-size: 12px; opacity: 0.8;">Help us understand how
                                visitors interact with our website</p>
                        </div>
                        <div class="toggle-switch" data-cookie="analytics">
                        </div>
                    </div>

                    <div class="cookie-setting-item">
                        <div>
                            <strong>Marketing Cookies</strong>
                            <p style="margin: 5px 0 0 0; font-size: 12px; opacity: 0.8;">Used to deliver relevant
                                advertisements</p>
                        </div>
                        <div class="toggle-switch" data-cookie="marketing">
                        </div>
                    </div>

                    <div class="cookie-setting-item">
                        <div>
                            <strong>Preference Cookies</strong>
                            <p style="margin: 5px 0 0 0; font-size: 12px; opacity: 0.8;">Remember your settings and
                                preferences</p>
                        </div>
                        <div class="toggle-switch" data-cookie="preferences">
                        </div>
                    </div>
                </div>
            </div>

            <div class="cookie-buttons">
                <button id="cookie-accept-all" class="cookie-btn cookie-btn-accept">
                    Accept All
                </button>
                <button id="cookie-decline" class="cookie-btn cookie-btn-decline">
                    Decline
                </button>
                <button id="cookie-settings-btn" class="cookie-btn cookie-btn-settings">
                    Settings
                </button>
                <button id="cookie-save-settings" class="cookie-btn cookie-btn-accept" style="display: none;">
                    Save Preferences
                </button>
            </div>
        </div>
    </div>

    <script>
        // --- STATE MANAGEMENT ---
        const state = {
            loanAmount: 300000,
            interestRate: 6.5,
            loanTerm: 30,
            downPayment: 0,
            propertyTaxes: 3000,
            homeInsurance: 1500,
            pmiMIP: 0,
            hoaFees: 0,
            salesTax: 0,
            carFees: 0,
            annualIncome: 75000,
            deductions: 13850,
            credits: 0,
            grossSalary: 60000,
            salaryTaxRate: 22,
            socialSecurityRate: 6.2,
            medicareRate: 1.45,
            loanType: 'Home Loan',
            // Calculated values
            totalMonthlyPayment: 0,
            principalInterest: 0,
            totalPrincipalInterest: 0,
            totalInterestPaid: 0,
            monthlyTaxes: 0,
            monthlyInsurance: 0,
            totalTaxDue: 0,
            effectiveTaxRate: 0,
            marginalTaxRate: 0,
            netSalary: 0,
            totalDeductions: 0,
            federalTax: 0,
            socialSecurityDeduction: 0,
            medicareDeduction: 0,
            deductionPercentage: 0,
            loanToValueRatio: 0,
            totalCostOfLoan: 0,
            showResults: false,
        };

        // --- DOM ELEMENT REFERENCES ---
        const mainContent = document.getElementById('main-content');
        const loanTypeSelector = document.getElementById('loan-type-selector');
        const inputFieldsContainer = document.getElementById('input-fields-container');
        const calculateBtn = document.getElementById('calculate-btn');
        const resultsSection = document.getElementById('results-section');
        const fieldDescriptionsContainer = document.getElementById('field-descriptions');
        const faqContainer = document.getElementById('faq-container');

        // --- HELPER FUNCTIONS ---
        function formatCurrency(value) {
            return `$${Number(value).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        }

        function formatNumber(value, decimals = 2) {
            return Number(value).toLocaleString('en-US', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        }

        function safeParseFloat(value, defaultValue = 0) {
            const parsed = parseFloat(value);
            return isNaN(parsed) ? defaultValue : parsed;
        }

        function roundToCents(value) {
            return Math.round(value * 100) / 100;
        }

        function calculateAmortizationSchedule(principal, annualRate, years) {
            const monthlyRate = annualRate / 100 / 12;
            const numberOfPayments = years * 12;
            const monthlyPayment = principal * (monthlyRate * Math.pow(1 + monthlyRate, numberOfPayments)) / (Math.pow(1 +
                monthlyRate, numberOfPayments) - 1);

            let balance = principal;
            let totalInterest = 0;
            const schedule = [];

            for (let month = 1; month <= numberOfPayments; month++) {
                const interestPayment = balance * monthlyRate;
                const principalPayment = monthlyPayment - interestPayment;
                balance -= principalPayment;
                totalInterest += interestPayment;

                if (month % 12 === 0 || month === numberOfPayments) {
                    schedule.push({
                        year: Math.ceil(month / 12),
                        month: month,
                        payment: roundToCents(monthlyPayment),
                        principal: roundToCents(principalPayment),
                        interest: roundToCents(interestPayment),
                        balance: roundToCents(Math.max(0, balance))
                    });
                }
            }

            return {
                monthlyPayment: roundToCents(monthlyPayment),
                totalInterest: roundToCents(totalInterest),
                totalPayments: roundToCents(monthlyPayment * numberOfPayments),
                schedule: schedule
            };
        }

        // --- INPUT VALIDATION ---
        function validateInputs() {
            const errors = [];

            switch (state.loanType) {
                case 'Home Loan':
                case 'Car Loan':
                    if (!state.loanAmount || state.loanAmount <= 0) {
                        errors.push('Loan amount must be greater than 0');
                    }
                    if (!state.interestRate || state.interestRate < 0 || state.interestRate > 50) {
                        errors.push('Interest rate must be between 0% and 50%');
                    }
                    if (!state.loanTerm || state.loanTerm <= 0 || state.loanTerm > 50) {
                        errors.push('Loan term must be between 1 and 50 years');
                    }
                    if (state.downPayment < 0) {
                        errors.push('Down payment cannot be negative');
                    }
                    if (state.downPayment >= state.loanAmount) {
                        errors.push('Down payment must be less than loan amount');
                    }
                    break;
                case 'Tax Calculation':
                    if (!state.annualIncome || state.annualIncome < 0) {
                        errors.push('Annual income must be greater than or equal to 0');
                    }
                    if (state.deductions < 0) {
                        errors.push('Deductions cannot be negative');
                    }
                    if (state.credits < 0) {
                        errors.push('Credits cannot be negative');
                    }
                    break;
                case 'Salary Calculation':
                    if (!state.grossSalary || state.grossSalary <= 0) {
                        errors.push('Gross salary must be greater than 0');
                    }
                    if (state.salaryTaxRate < 0 || state.salaryTaxRate > 50) {
                        errors.push('Tax rate must be between 0% and 50%');
                    }
                    if (state.socialSecurityRate < 0 || state.socialSecurityRate > 20) {
                        errors.push('Social Security rate must be between 0% and 20%');
                    }
                    if (state.medicareRate < 0 || state.medicareRate > 10) {
                        errors.push('Medicare rate must be between 0% and 10%');
                    }
                    break;
            }

            return errors;
        }

        // --- ENHANCED CALCULATION LOGIC ---
        function calculateHomeLoan() {
            const principal = Math.max(0, safeParseFloat(state.loanAmount) - safeParseFloat(state.downPayment));
            const annualRate = safeParseFloat(state.interestRate);
            const years = safeParseFloat(state.loanTerm);

            // Calculate amortization details
            const amortization = calculateAmortizationSchedule(principal, annualRate, years);

            state.principalInterest = amortization.monthlyPayment;
            state.totalPrincipalInterest = amortization.totalPayments;
            state.totalInterestPaid = amortization.totalInterest;
            state.monthlyTaxes = roundToCents(safeParseFloat(state.propertyTaxes) / 12);
            state.monthlyInsurance = roundToCents(safeParseFloat(state.homeInsurance) / 12);

            const pmi = safeParseFloat(state.pmiMIP);
            const hoa = safeParseFloat(state.hoaFees);
            state.totalMonthlyPayment = roundToCents(amortization.monthlyPayment + state.monthlyTaxes + state
                .monthlyInsurance + pmi + hoa);

            // Additional calculations
            state.loanToValueRatio = roundToCents((principal / safeParseFloat(state.loanAmount)) * 100);
            state.totalCostOfLoan = roundToCents(amortization.totalPayments + (state.monthlyTaxes * years * 12) + (state
                .monthlyInsurance * years * 12) + (pmi * years * 12) + (hoa * years * 12));
        }

        function calculateCarLoan() {
            const principal = Math.max(0, safeParseFloat(state.loanAmount) - safeParseFloat(state.downPayment));
            const annualRate = safeParseFloat(state.interestRate);
            const years = safeParseFloat(state.loanTerm);

            // Calculate amortization details
            const amortization = calculateAmortizationSchedule(principal, annualRate, years);

            state.principalInterest = amortization.monthlyPayment;
            state.totalInterestPaid = amortization.totalInterest;
            state.totalPrincipalInterest = amortization.totalPayments;

            const salesTax = safeParseFloat(state.salesTax);
            const carFees = safeParseFloat(state.carFees);
            const totalFees = salesTax + carFees;

            // For car loans, fees are typically one-time costs
            state.totalMonthlyPayment = amortization.monthlyPayment;
            state.totalCostOfLoan = roundToCents(amortization.totalPayments + totalFees);
            state.loanToValueRatio = roundToCents((principal / safeParseFloat(state.loanAmount)) * 100);
        }

        function calculateTax() {
            const grossIncome = safeParseFloat(state.annualIncome);
            const deductions = safeParseFloat(state.deductions);
            const credits = safeParseFloat(state.credits);

            const taxableIncome = Math.max(0, grossIncome - deductions);

            // Progressive tax brackets (2024 Federal Tax Brackets for Single Filer)
            let totalTax = 0;
            let effectiveRate = 0;

            if (taxableIncome > 0) {
                if (taxableIncome <= 11000) {
                    totalTax = taxableIncome * 0.10;
                } else if (taxableIncome <= 44725) {
                    totalTax = 1100 + (taxableIncome - 11000) * 0.12;
                } else if (taxableIncome <= 95375) {
                    totalTax = 5147 + (taxableIncome - 44725) * 0.22;
                } else if (taxableIncome <= 182050) {
                    totalTax = 16290 + (taxableIncome - 95375) * 0.24;
                } else if (taxableIncome <= 231250) {
                    totalTax = 37104 + (taxableIncome - 182050) * 0.32;
                } else if (taxableIncome <= 578125) {
                    totalTax = 52832 + (taxableIncome - 231250) * 0.35;
                } else {
                    totalTax = 174238.25 + (taxableIncome - 578125) * 0.37;
                }

                effectiveRate = (totalTax / grossIncome) * 100;
            }

            // Apply credits (reduce tax owed)
            const finalTax = Math.max(0, totalTax - credits);
            state.totalTaxDue = roundToCents(finalTax);
            state.effectiveTaxRate = roundToCents(effectiveRate);
            state.marginalTaxRate = getMarginalTaxRate(taxableIncome);
        }

        function getMarginalTaxRate(taxableIncome) {
            if (taxableIncome <= 11000) return 10;
            if (taxableIncome <= 44725) return 12;
            if (taxableIncome <= 95375) return 22;
            if (taxableIncome <= 182050) return 24;
            if (taxableIncome <= 231250) return 32;
            if (taxableIncome <= 578125) return 35;
            return 37;
        }

        function calculateSalary() {
            const grossSalary = safeParseFloat(state.grossSalary);
            const taxRate = safeParseFloat(state.salaryTaxRate) / 100;
            const socialSecurityRate = safeParseFloat(state.socialSecurityRate) / 100;
            const medicareRate = safeParseFloat(state.medicareRate) / 100;

            // Calculate deductions
            const federalTax = roundToCents(grossSalary * taxRate);

            // Social Security (6.2% on income up to $160,200 in 2024)
            const socialSecurityWageBase = 160200;
            const socialSecurityWage = Math.min(grossSalary, socialSecurityWageBase);
            const socialSecurityDeduction = roundToCents(socialSecurityWage * socialSecurityRate);

            // Medicare (1.45% on all wages, 2.35% on wages over $200,000 for single filers)
            let medicareDeduction = roundToCents(grossSalary * medicareRate);
            if (grossSalary > 200000) {
                const additionalMedicare = (grossSalary - 200000) * 0.009; // Additional 0.9%
                medicareDeduction += roundToCents(additionalMedicare);
            }

            state.totalDeductions = roundToCents(federalTax + socialSecurityDeduction + medicareDeduction);
            state.netSalary = roundToCents(grossSalary - state.totalDeductions);

            // Additional calculations
            state.federalTax = federalTax;
            state.socialSecurityDeduction = socialSecurityDeduction;
            state.medicareDeduction = medicareDeduction;
            state.deductionPercentage = roundToCents((state.totalDeductions / grossSalary) * 100);
        }

        // --- MAIN CALCULATION FUNCTION ---
        function performCalculation() {
            const validationErrors = validateInputs();

            if (validationErrors.length > 0) {
                alert('Please fix the following errors:\n' + validationErrors.join('\n'));
                return false;
            }

            try {
                switch (state.loanType) {
                    case 'Home Loan':
                        calculateHomeLoan();
                        break;
                    case 'Car Loan':
                        calculateCarLoan();
                        break;
                    case 'Tax Calculation':
                        calculateTax();
                        break;
                    case 'Salary Calculation':
                        calculateSalary();
                        break;
                    default:
                        throw new Error('Invalid calculation type');
                }
                return true;
            } catch (error) {
                console.error('Calculation error:', error);
                alert('An error occurred during calculation. Please check your inputs.');
                return false;
            }
        }

        function handleDownloadPdf() {
            const content = `
Financial Calculation Report

--- Home Loan Details ---
Loan Amount: ${formatCurrency(state.loanAmount)}
Interest Rate: ${Number(state.interestRate).toFixed(2)}%
Loan Term: ${state.loanTerm} years
Down Payment: ${formatCurrency(state.downPayment)}

--- Estimated Payments ---
Total Monthly Payment: ${formatCurrency(state.totalMonthlyPayment)}
Principal & Interest: ${formatCurrency(state.principalInterest)}
Total Principal & Interest Payable: ${formatCurrency(state.totalPrincipalInterest)}
Property Taxes: ${formatCurrency(state.monthlyTaxes)}
Homeowners Insurance: ${formatCurrency(state.monthlyInsurance)}
PMI/MIP: ${formatCurrency(state.pmiMIP)}
HOA Fees: ${formatCurrency(state.hoaFees)}

Disclaimer: The calculations provided are estimates only and do not constitute financial advice or a loan commitment.
    `;
            const blob = new Blob([content], {
                type: 'text/plain'
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'loan_calculation_report.txt';
            a.click();
            URL.revokeObjectURL(url);
        }

        // --- UI RENDERING FUNCTIONS ---
        function renderInputFields() {
            let html = '';
            switch (state.loanType) {
                case 'Home Loan':
                    html = `
          <div class="relative"><label class="form-label block text-sm font-medium text-gray-700 mb-1">Loan Amount ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="input-icon h-4 w-4 sm:h-5 sm:w-5 text-gray-400"><path d="M2 13V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v7"></path><path d="M2 13h20"></path><path d="M2 17h20"></path><line x1="10" y1="9" x2="10" y2="21"></line><line x1="14" y1="9" x2="14" y2="21"></line></svg></div><input id="loan-amount" type="number" value="${state.loanAmount}" class="input-field block w-full rounded-md border-gray-300 pl-8 sm:pl-10 pr-3 sm:pr-4 py-2 sm:py-2.5 text-sm sm:text-sm focus:border-indigo-500 focus:ring-indigo-500" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Interest Rate (%)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M21.2 3.8a2 2 0 0 0-2.9 0L14 8.1a2 2 0 0 0-2.7 2.7L8.1 14a2 2 0 0 0 0 2.9l4.5 4.5a2 2 0 0 0 2.9 0L21.2 18.1a2 2 0 0 0 0-2.9L18.1 14a2 2 0 0 0-2.9-2.7z"></path><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="18" y1="18" x2="18.01" y2="18"></line></svg></div><input id="interest-rate" type="number" value="${state.interestRate}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Loan Term (years)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg></div><input id="loan-term" type="number" value="${state.loanTerm}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Down Payment ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></div><input id="down-payment" type="number" value="${state.downPayment}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Annual Property Taxes ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H15a3.5 3.5 0 0 1 0 7H6"></path></svg></div><input id="property-taxes" type="number" value="${state.propertyTaxes}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Homeowners Insurance ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg></div><input id="home-insurance" type="number" value="${state.homeInsurance}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">PMI/MIP ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></div><input id="pmi-mip" type="number" value="${state.pmiMIP}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">HOA Fees ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></div><input id="hoa-fees" type="number" value="${state.hoaFees}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
        `;
                    break;
                case 'Car Loan':
                    html = `
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Car Price ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M16 17a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-5l-1.5-1.5a.5.5 0 0 1-.5-.5V9a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1.5a.5.5 0 0 1-.5.5L16 12v5z"></path></svg></div><input id="car-price" type="number" value="${state.loanAmount}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Interest Rate (%)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M21.2 3.8a2 2 0 0 0-2.9 0L14 8.1a2 2 0 0 0-2.7 2.7L8.1 14a2 2 0 0 0 0 2.9l4.5 4.5a2 2 0 0 0 2.9 0L21.2 18.1a2 2 0 0 0 0-2.9L18.1 14a2 2 0 0 0-2.9-2.7z"></path><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="18" y1="18" x2="18.01" y2="18"></line></svg></div><input id="car-interest-rate" type="number" value="${state.interestRate}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Loan Term (years)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M12 2v20"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H16"></path><path d="M8 15h11a3.5 3.5 0 0 1 0 7H8"></path></svg></div><input id="car-loan-term" type="number" value="${state.loanTerm}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Down Payment ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></div><input id="car-down-payment" type="number" value="${state.downPayment}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Sales Tax ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H15a3.5 3.5 0 0 1 0 7H6"></path></svg></div><input id="sales-tax" type="number" value="${state.salesTax}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Licensing & Fees ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg></div><input id="car-fees" type="number" value="${state.carFees}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
        `;
                    break;
                case 'Tax Calculation':
                    html = `
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Annual Income ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></div><input id="annual-income" type="number" value="${state.annualIncome}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Deductions ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><line x1="5" y1="12" x2="19" y2="12"></line></svg></div><input id="deductions" type="number" value="${state.deductions}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Credits ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></div><input id="credits" type="number" value="${state.credits}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
        `;
                    break;
                case 'Salary Calculation':
                    html = `
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Gross Salary ($)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H15a3.5 3.5 0 0 1 0 7H6"></path></svg></div><input id="gross-salary" type="number" value="${state.grossSalary}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Federal Tax Rate (%)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M21.2 3.8a2 2 0 0 0-2.9 0L14 8.1a2 2 0 0 0-2.7 2.7L8.1 14a2 2 0 0 0 0 2.9l4.5 4.5a2 2 0 0 0 2.9 0L21.2 18.1a2 2 0 0 0 0-2.9L18.1 14a2 2 0 0 0-2.9-2.7z"></path><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="18" y1="18" x2="18.01" y2="18"></line></svg></div><input id="salary-tax-rate" type="number" value="${state.salaryTaxRate}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Social Security Rate (%)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M21.2 3.8a2 2 0 0 0-2.9 0L14 8.1a2 2 0 0 0-2.7 2.7L8.1 14a2 2 0 0 0 0 2.9l4.5 4.5a2 2 0 0 0 2.9 0L21.2 18.1a2 2 0 0 0 0-2.9L18.1 14a2 2 0 0 0-2.9-2.7z"></path><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="18" y1="18" x2="18.01" y2="18"></line></svg></div><input id="social-security-rate" type="number" value="${state.socialSecurityRate}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
          <div class="relative"><label class="block text-sm font-medium text-gray-700 mb-1">Medicare Rate (%)</label><div class="relative mt-1 rounded-md shadow-sm"><div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-400"><path d="M21.2 3.8a2 2 0 0 0-2.9 0L14 8.1a2 2 0 0 0-2.7 2.7L8.1 14a2 2 0 0 0 0 2.9l4.5 4.5a2 2 0 0 0 2.9 0L21.2 18.1a2 2 0 0 0 0-2.9L18.1 14a2 2 0 0 0-2.9-2.7z"></path><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="18" y1="18" x2="18.01" y2="18"></line></svg></div><input id="medicare-rate" type="number" value="${state.medicareRate}" class="block w-full rounded-md border-gray-300 pl-10 pr-4 py-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" step="any" min="0"></div></div>
        `;
                    break;
                default:
                    html = '';
            }
            inputFieldsContainer.innerHTML = html;
            attachInputListeners();
        }

        function renderResults() {
            let html = '';
            switch (state.loanType) {
                case 'Home Loan':
                    html = `
          <div class="space-y-6">
            <h2 class="text-2xl font-bold text-gray-700">Your Estimated Home Loan</h2>
            <div class="p-6 bg-indigo-50 rounded-2xl shadow-lg">
              <h3 class="text-xl font-bold text-indigo-800">Total Monthly Payment</h3>
              <p class="text-5xl font-extrabold text-indigo-700 mt-2">${formatCurrency(state.totalMonthlyPayment)}</p>
              <div class="mt-4 flex justify-center">
                <button id="download-btn" class="px-6 py-2 bg-white text-indigo-600 font-semibold rounded-full shadow-md hover:bg-gray-100 transition-colors">
                  Download
                </button>
              </div>
            </div>
            <div class="p-6 bg-white rounded-2xl shadow-lg border">
              <h3 class="text-xl font-bold text-gray-700 mb-4">Payment Breakdown</h3>
              <div class="space-y-3">
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-indigo-200 mr-2"></div><span>Principal & Interest</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.principalInterest)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-green-200 mr-2"></div><span>Property Taxes</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.monthlyTaxes)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-yellow-200 mr-2"></div><span>Homeowners Insurance</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.monthlyInsurance)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-red-200 mr-2"></div><span>PMI/MIP</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.pmiMIP)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-purple-200 mr-2"></div><span>HOA Fees</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.hoaFees)}</span>
                </div>
              </div>
            </div>
            <div class="p-6 bg-gray-50 rounded-2xl shadow-lg border">
              <h3 class="text-xl font-bold text-gray-700 mb-4">Loan Summary</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                  <div class="flex justify-between text-sm">
                    <span>Total Interest Paid:</span>
                    <span class="font-semibold">${formatCurrency(state.totalInterestPaid)}</span>
                  </div>
                  <div class="flex justify-between text-sm">
                    <span>Total Cost of Loan:</span>
                    <span class="font-semibold">${formatCurrency(state.totalCostOfLoan)}</span>
                  </div>
                </div>
                <div class="space-y-2">
                  <div class="flex justify-between text-sm">
                    <span>Loan-to-Value Ratio:</span>
                    <span class="font-semibold">${formatNumber(state.loanToValueRatio, 1)}%</span>
                  </div>
                  <div class="flex justify-between text-sm">
                    <span>Total Payments:</span>
                    <span class="font-semibold">${formatCurrency(state.totalPrincipalInterest)}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        `;
                    break;
                case 'Car Loan':
                    html = `
          <div class="space-y-6">
            <h2 class="text-2xl font-bold text-gray-700">Your Car Loan Estimate</h2>
            <div class="p-6 bg-indigo-50 rounded-2xl shadow-lg">
              <h3 class="text-xl font-bold text-indigo-800">Monthly Payment</h3>
              <p class="text-5xl font-extrabold text-indigo-700 mt-2">${formatCurrency(state.totalMonthlyPayment)}</p>
            </div>
            <div class="p-6 bg-white rounded-2xl shadow-lg border">
              <h3 class="text-xl font-bold text-gray-700 mb-4">Payment Breakdown</h3>
              <div class="space-y-3">
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-indigo-200 mr-2"></div><span>Principal & Interest</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.principalInterest)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-green-200 mr-2"></div><span>Sales Tax (One-time)</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.salesTax)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-yellow-200 mr-2"></div><span>Licensing & Fees (One-time)</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.carFees)}</span>
                </div>
              </div>
            </div>
            <div class="p-6 bg-gray-50 rounded-2xl shadow-lg border">
              <h3 class="text-xl font-bold text-gray-700 mb-4">Loan Summary</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                  <div class="flex justify-between text-sm">
                    <span>Total Interest Paid:</span>
                    <span class="font-semibold">${formatCurrency(state.totalInterestPaid)}</span>
                  </div>
                  <div class="flex justify-between text-sm">
                    <span>Total Cost of Loan:</span>
                    <span class="font-semibold">${formatCurrency(state.totalCostOfLoan)}</span>
                  </div>
                </div>
                <div class="space-y-2">
                  <div class="flex justify-between text-sm">
                    <span>Loan-to-Value Ratio:</span>
                    <span class="font-semibold">${formatNumber(state.loanToValueRatio, 1)}%</span>
                  </div>
                  <div class="flex justify-between text-sm">
                    <span>Total Payments:</span>
                    <span class="font-semibold">${formatCurrency(state.totalPrincipalInterest)}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        `;
                    break;
                case 'Tax Calculation':
                    html = `
          <div class="space-y-6">
            <h2 class="text-2xl font-bold text-gray-700">Tax Calculation Results</h2>
            <div class="p-6 bg-indigo-50 rounded-2xl shadow-lg">
              <h3 class="text-xl font-bold text-indigo-800">Estimated Total Tax Due</h3>
              <p class="text-5xl font-extrabold text-indigo-700 mt-2">${formatCurrency(state.totalTaxDue)}</p>
            </div>
            <div class="p-6 bg-white rounded-2xl shadow-lg border">
              <h3 class="text-xl font-bold text-gray-700 mb-4">Tax Breakdown</h3>
              <div class="space-y-3">
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-blue-200 mr-2"></div><span>Gross Income</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.annualIncome)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-green-200 mr-2"></div><span>Deductions</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.deductions)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-yellow-200 mr-2"></div><span>Taxable Income</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(Math.max(0, state.annualIncome - state.deductions))}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-red-200 mr-2"></div><span>Tax Credits</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.credits)}</span>
                </div>
              </div>
            </div>
            <div class="p-6 bg-gray-50 rounded-2xl shadow-lg border">
              <h3 class="text-xl font-bold text-gray-700 mb-4">Tax Rates</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                  <div class="flex justify-between text-sm">
                    <span>Effective Tax Rate:</span>
                    <span class="font-semibold">${formatNumber(state.effectiveTaxRate, 2)}%</span>
                  </div>
                  <div class="flex justify-between text-sm">
                    <span>Marginal Tax Rate:</span>
                    <span class="font-semibold">${state.marginalTaxRate}%</span>
                  </div>
                </div>
              </div>
              <p class="mt-4 text-sm text-gray-500 italic">
                Note: This is a simplified calculation using 2024 federal tax brackets for single filers. State and local taxes are not included.
              </p>
            </div>
          </div>
        `;
                    break;
                case 'Salary Calculation':
                    html = `
          <div class="space-y-6">
            <h2 class="text-2xl font-bold text-gray-700">Salary Calculation Results</h2>
            <div class="p-6 bg-indigo-50 rounded-2xl shadow-lg">
              <h3 class="text-xl font-bold text-indigo-800">Net Take-Home Pay</h3>
              <p class="text-5xl font-extrabold text-indigo-700 mt-2">${formatCurrency(state.netSalary)}</p>
            </div>
            <div class="p-6 bg-white rounded-2xl shadow-lg border">
              <h3 class="text-xl font-bold text-gray-700 mb-4">Deductions Breakdown</h3>
              <div class="space-y-3">
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-gray-200 mr-2"></div><span>Gross Salary</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.grossSalary)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-blue-200 mr-2"></div><span>Federal Tax</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.federalTax)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-green-200 mr-2"></div><span>Social Security</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.socialSecurityDeduction)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-yellow-200 mr-2"></div><span>Medicare</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.medicareDeduction)}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-medium border-t pt-2">
                  <div class="flex items-center"><div class="w-3 h-3 rounded-full bg-red-200 mr-2"></div><span>Total Deductions</span></div>
                  <span class="font-semibold text-gray-900">${formatCurrency(state.totalDeductions)}</span>
                </div>
              </div>
            </div>
            <div class="p-6 bg-gray-50 rounded-2xl shadow-lg border">
              <h3 class="text-xl font-bold text-gray-700 mb-4">Summary</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                  <div class="flex justify-between text-sm">
                    <span>Deduction Percentage:</span>
                    <span class="font-semibold">${formatNumber(state.deductionPercentage, 1)}%</span>
                  </div>
                  <div class="flex justify-between text-sm">
                    <span>Take-Home Percentage:</span>
                    <span class="font-semibold">${formatNumber(100 - state.deductionPercentage, 1)}%</span>
                  </div>
                </div>
              </div>
              <p class="mt-4 text-sm text-gray-500 italic">
                Note: This calculation includes standard federal tax, Social Security (6.2% up to $160,200), and Medicare (1.45% + 0.9% for high earners). State and local taxes may apply.
              </p>
            </div>
          </div>
        `;
                    break;
                default:
                    html = '';
            }
            resultsSection.innerHTML = html;
            if (state.showResults) {
                resultsSection.classList.remove('hidden');
                if (state.loanType === 'Home Loan') {
                    document.getElementById('download-btn').addEventListener('click', handleDownloadPdf);
                }
                // Scroll to results section
                setTimeout(() => {
                    resultsSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 100);
            } else {
                resultsSection.classList.add('hidden');
            }
        }

        function renderFieldDescriptions() {
            let html = '';
            switch (state.loanType) {
                case 'Home Loan':
                    html = `
          <li><span class="font-semibold">Loan Amount:</span> The total amount you are borrowing for the manufactured home.</li>
          <li><span class="font-semibold">Interest Rate (%):</span> The annual percentage rate of interest on your loan.</li>
          <li><span class="font-semibold">Loan Term (years):</span> The duration of the loan, or how many years you have to pay it back.</li>
          <li><span class="font-semibold">Down Payment ($):</span> The initial amount of money you pay upfront to secure the loan.</li>
          <li><span class="font-semibold">Annual Property Taxes ($):</span> The yearly taxes on the property, divided by 12 for the monthly payment.</li>
          <li><span class="font-semibold">Homeowners Insurance ($):</span> The annual cost of your homeowners insurance, paid monthly.</li>
          <li><span class="font-semibold">PMI/MIP ($):</span> Private Mortgage Insurance (PMI) or Mortgage Insurance Premium (MIP) is an additional fee for certain loans, usually when the down payment is less than 20%.</li>
          <li><span class="font-semibold">HOA Fees ($):</span> Homeowners Association fees, if applicable to your property.</li>
        `;
                    break;
                case 'Car Loan':
                    html = `
          <li><span class="font-semibold">Car Price ($):</span> The total price of the vehicle.</li>
          <li><span class="font-semibold">Interest Rate (%):</span> The annual percentage rate of interest on your car loan.</li>
          <li><span class="font-semibold">Loan Term (years):</span> The duration of the car loan in years.</li>
          <li><span class="font-semibold">Down Payment ($):</span> The initial amount of money you pay upfront.</li>
          <li><span class="font-semibold">Sales Tax ($):</span> The total sales tax on the vehicle.</li>
          <li><span class="font-semibold">Licensing & Fees ($):</span> One-time fees for title, registration, and other administrative costs.</li>
        `;
                    break;
                case 'Tax Calculation':
                    html = `
          <li><span class="font-semibold">Annual Income ($):</span> Your total yearly earnings.</li>
          <li><span class="font-semibold">Deductions ($):</span> Amounts subtracted from your gross income to lower your taxable income.</li>
          <li><span class="font-semibold">Credits ($):</span> Amounts that directly reduce the amount of tax you owe.</li>
        `;
                    break;
                case 'Salary Calculation':
                    html = `
          <li><span class="font-semibold">Gross Salary ($):</span> Your total yearly earnings before any deductions.</li>
          <li><span class="font-semibold">Federal Tax Rate (%):</span> The percentage of your income paid in federal taxes.</li>
          <li><span class="font-semibold">Social Security Rate (%):</span> The percentage of your income deducted for Social Security.</li>
          <li><span class="font-semibold">Medicare Rate (%):</span> The percentage of your income deducted for Medicare.</li>
        `;
                    break;
                default:
                    html = '';
            }
            fieldDescriptionsContainer.innerHTML = html;
        }

        function renderFAQs() {
            const faqData = {
                'Home Loan': [{
                        question: "What is a manufactured home mortgage?",
                        answer: "A manufactured home mortgage is a loan specifically for purchasing or refinancing manufactured homes. These homes are built in a factory and placed on a specific site, and the loan terms may vary from traditional home mortgages."
                    },
                    {
                        question: "How do I use the Manufactured Home Mortgage Calculator?",
                        answer: "To use the calculator, enter the loan amount, interest rate, and loan term. The calculator will show an estimated monthly payment based on your inputs."
                    },
                    {
                        question: "Who is the best lender for manufactured homes?",
                        answer: "The best lender for a manufactured home mortgage depends on your financial situation, credit score, and loan requirements. Research lenders that specialize in manufactured home loans and compare rates, terms, and customer reviews to find a good match."
                    },
                    {
                        question: "How much is a $100k mortgage over 15 years?",
                        answer: "A $100,000 mortgage over 15 years would depend on the interest rate. For example, at a 5% interest rate, the monthly payment would be approximately $790. Use our calculator for exact estimates based on your specific rate."
                    },
                    {
                        question: "What is the longest you can finance a mobile home?",
                        answer: "Most lenders offer financing for mobile homes up to 30 years, though terms can vary. Some lenders may offer shorter terms depending on factors like the home’s age and type."
                    },
                    {
                        question: "What information do I need to get an accurate estimate?",
                        answer: "For the most accurate results, have these details ready: **Loan Amount**: The total amount you wish to borrow, **Interest Rate**: The percentage rate expected on the loan, **Loan Term**: The number of years to repay the loan."
                    },
                    {
                        question: "How is the mortgage calculated?",
                        answer: "The mortgage is calculated by taking the loan amount, interest rate, and loan term, then dividing it into equal monthly payments over the chosen term. This formula factors in the interest rate to estimate your total cost of borrowing."
                    },
                    {
                        question: "How accurate are the payment estimates?",
                        answer: "The payment estimates are close approximations based on the details you enter. Actual payments may vary depending on additional factors, such as insurance, taxes, and specific loan terms."
                    },
                    {
                        question: "Can I use this calculator for a mobile home loan?",
                        answer: "Yes, this calculator can provide estimates for both manufactured and mobile home loans. Just enter the loan details as you would for any manufactured home mortgage."
                    },
                    {
                        question: "Are there any additional costs besides the monthly payment?",
                        answer: "Yes, in addition to the monthly payment, you may need to consider property taxes, insurance, and other fees associated with owning a manufactured home."
                    },
                    {
                        question: "How do I know what interest rate to enter?",
                        answer: "The interest rate varies based on lender offers, your credit score, and other factors. Check with your lender for the most accurate rate or use an estimated rate if you’re just exploring options."
                    },
                    {
                        question: "Does the calculator work for refinancing a manufactured home?",
                        answer: "Yes, this calculator can estimate payments for both new purchases and refinancing manufactured home loans."
                    },
                    {
                        question: "How is a manufactured home mortgage different from a traditional home mortgage?",
                        answer: "Manufactured home mortgages often have different requirements, such as the type of property and foundation. These mortgages may have different terms and may be considered personal property loans, depending on the home’s setup."
                    },
                    {
                        question: "Can I get a mortgage for a manufactured home if I have bad credit?",
                        answer: "Manufactured home mortgage options vary by lender. Some lenders offer loans for buyers with lower credit scores, though rates and terms may differ. Check with specific lenders for their requirements."
                    },
                ],
                'Car Loan': [{
                        question: "How does the loan term affect my car payments?",
                        answer: "A longer loan term (e.g., 6 years) will result in a lower monthly payment, but you'll pay more in total interest over the life of the loan. A shorter term (e.g., 3 years) means a higher monthly payment but less total interest."
                    },
                    {
                        question: "Why are my fees separate from the loan amount?",
                        answer: "Fees like sales tax and registration are often upfront costs that can either be paid in cash or rolled into the total loan amount, increasing your principal."
                    },
                ],
                'Tax Calculation': [{
                        question: "What is the difference between a deduction and a credit?",
                        answer: "A deduction reduces your taxable income, which in turn reduces the amount of tax you owe. A credit directly reduces the amount of tax you owe, dollar for dollar."
                    },
                    {
                        question: "Why is this only an estimate?",
                        answer: "Tax laws are complex and depend on many factors, including your filing status and state/local taxes. This calculator provides a simplified estimate for informational purposes."
                    },
                ],
                'Salary Calculation': [{
                        question: "What is gross vs. net salary?",
                        answer: "Gross salary is your total pay before any deductions. Net salary is your take-home pay after deductions for taxes, insurance, and other fees."
                    },
                    {
                        question: "What is FICA?",
                        answer: "FICA stands for the Federal Insurance Contributions Act. It's the combined name for Social Security and Medicare taxes deducted from your paycheck to fund these programs."
                    },
                ],
            };

            let html = '';
            const faqs = faqData[state.loanType] || [];
            faqs.forEach((faq, index) => {
                html += `
        <div class="border-b border-gray-300 last:border-b-0">
          <button id="faq-q-${index}" class="flex justify-between items-center w-full px-4 py-3 text-left focus:outline-none transition-colors">
            <span class="font-semibold text-gray-800">${faq.question}</span>
            <svg class="w-5 h-5 transition-transform duration-300 transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div id="faq-a-${index}" class="px-4 py-3 text-gray-600 hidden">
            <p>${faq.answer}</p>
          </div>
        </div>
      `;
            });
            faqContainer.innerHTML = html;
            attachFaqListeners(faqs.length);
        }

        function attachInputListeners() {
            const inputMap = {
                'loan-amount': value => state.loanAmount = value,
                'interest-rate': value => state.interestRate = value,
                'loan-term': value => state.loanTerm = value,
                'down-payment': value => state.downPayment = value,
                'property-taxes': value => state.propertyTaxes = value,
                'home-insurance': value => state.homeInsurance = value,
                'pmi-mip': value => state.pmiMIP = value,
                'hoa-fees': value => state.hoaFees = value,
                'car-price': value => state.loanAmount = value,
                'car-interest-rate': value => state.interestRate = value,
                'car-loan-term': value => state.loanTerm = value,
                'car-down-payment': value => state.downPayment = value,
                'sales-tax': value => state.salesTax = value,
                'car-fees': value => state.carFees = value,
                'annual-income': value => state.annualIncome = value,
                'deductions': value => state.deductions = value,
                'credits': value => state.credits = value,
                'gross-salary': value => state.grossSalary = value,
                'salary-tax-rate': value => state.salaryTaxRate = value,
                'social-security-rate': value => state.socialSecurityRate = value,
                'medicare-rate': value => state.medicareRate = value,
            };

            Object.keys(inputMap).forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('input', (e) => {
                        inputMap[id](e.target.value);
                        // Hide results when an input changes
                        state.showResults = false;
                        renderResults();
                    });
                }
            });
        }

        function attachFaqListeners(count) {
            for (let i = 0; i < count; i++) {
                const qBtn = document.getElementById(`faq-q-${i}`);
                const aDiv = document.getElementById(`faq-a-${i}`);
                const svg = qBtn.querySelector('svg');

                if (qBtn && aDiv) {
                    qBtn.addEventListener('click', () => {
                        const isOpen = aDiv.classList.toggle('hidden');
                        svg.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
                    });
                }
            }
        }

        // --- INITIALIZATION AND EVENT LISTENERS ---
        document.addEventListener('DOMContentLoaded', () => {
            // Initial render of fields and FAQs
            renderInputFields();
            renderFieldDescriptions();
            renderFAQs();

            // Event listener for calculation type radio buttons
            loanTypeSelector.addEventListener('change', (e) => {
                state.loanType = e.target.value;
                state.showResults = false;
                renderInputFields();
                renderFieldDescriptions();
                renderFAQs();
            });

            // Event listener for the main calculate button
            calculateBtn.addEventListener('click', () => {
                if (performCalculation()) {
                    state.showResults = true;
                    renderResults();
                }
            });
        });

        // --- COOKIE CONSENT FUNCTIONALITY ---
        class CookieConsent {
            constructor() {
                this.cookieName = 'cookie_consent';
                this.cookieExpiry = 365; // days
                this.consentBanner = document.getElementById('cookie-consent');
                this.settingsPanel = document.getElementById('cookie-settings');
                this.settingsBtn = document.getElementById('cookie-settings-btn');
                this.saveSettingsBtn = document.getElementById('cookie-save-settings');
                this.acceptAllBtn = document.getElementById('cookie-accept-all');
                this.declineBtn = document.getElementById('cookie-decline');

                this.cookiePreferences = {
                    essential: true,
                    analytics: false,
                    marketing: false,
                    preferences: false
                };

                this.init();
            }

            init() {
                // Check if user has already given consent
                if (!this.hasConsent()) {
                    this.showBanner();
                }

                this.attachEventListeners();
            }

            hasConsent() {
                return localStorage.getItem(this.cookieName) !== null;
            }

            showBanner() {
                setTimeout(() => {
                    this.consentBanner.classList.add('show');
                }, 1000); // Show after 1 second
            }

            hideBanner() {
                this.consentBanner.classList.remove('show');
                setTimeout(() => {
                    this.consentBanner.style.display = 'none';
                }, 300);
            }

            attachEventListeners() {
                // Accept All button
                this.acceptAllBtn.addEventListener('click', () => {
                    this.cookiePreferences = {
                        essential: true,
                        analytics: true,
                        marketing: true,
                        preferences: true
                    };
                    this.saveConsent();
                    this.hideBanner();
                    this.showSuccessMessage('All cookies accepted!');
                });

                // Decline button
                this.declineBtn.addEventListener('click', () => {
                    this.cookiePreferences = {
                        essential: true,
                        analytics: false,
                        marketing: false,
                        preferences: false
                    };
                    this.saveConsent();
                    this.hideBanner();
                    this.showSuccessMessage('Only essential cookies accepted.');
                });

                // Settings button
                this.settingsBtn.addEventListener('click', () => {
                    this.toggleSettings();
                });

                // Save settings button
                this.saveSettingsBtn.addEventListener('click', () => {
                    this.saveCustomConsent();
                    this.hideBanner();
                    this.showSuccessMessage('Cookie preferences saved!');
                });

                // Toggle switches
                document.querySelectorAll('.toggle-switch').forEach(toggle => {
                    toggle.addEventListener('click', () => {
                        const cookieType = toggle.dataset.cookie;
                        if (cookieType !== 'essential') { // Essential cookies cannot be disabled
                            toggle.classList.toggle('active');
                        }
                    });
                });
            }

            toggleSettings() {
                const isVisible = this.settingsPanel.classList.contains('show');

                if (isVisible) {
                    this.settingsPanel.classList.remove('show');
                    this.settingsBtn.textContent = 'Settings';
                    this.saveSettingsBtn.style.display = 'none';
                } else {
                    this.settingsPanel.classList.add('show');
                    this.settingsBtn.textContent = 'Hide Settings';
                    this.saveSettingsBtn.style.display = 'inline-block';
                }
            }

            saveCustomConsent() {
                // Get current toggle states
                document.querySelectorAll('.toggle-switch').forEach(toggle => {
                    const cookieType = toggle.dataset.cookie;
                    this.cookiePreferences[cookieType] = toggle.classList.contains('active');
                });

                this.saveConsent();
            }

            saveConsent() {
                const consentData = {
                    preferences: this.cookiePreferences,
                    timestamp: new Date().toISOString(),
                    version: '1.0'
                };

                localStorage.setItem(this.cookieName, JSON.stringify(consentData));

                // Set actual cookies based on preferences
                this.setCookies();

                // Trigger analytics if accepted
                if (this.cookiePreferences.analytics) {
                    this.initializeAnalytics();
                }
            }

            setCookies() {
                const expiryDate = new Date();
                expiryDate.setDate(expiryDate.getDate() + this.cookieExpiry);

                // Essential cookies (always set)
                document.cookie = `essential_cookies=true; expires=${expiryDate.toUTCString()}; path=/; SameSite=Lax`;

                // Analytics cookies
                if (this.cookiePreferences.analytics) {
                    document.cookie =
                        `analytics_cookies=true; expires=${expiryDate.toUTCString()}; path=/; SameSite=Lax`;
                }

                // Marketing cookies
                if (this.cookiePreferences.marketing) {
                    document.cookie =
                        `marketing_cookies=true; expires=${expiryDate.toUTCString()}; path=/; SameSite=Lax`;
                }

                // Preference cookies
                if (this.cookiePreferences.preferences) {
                    document.cookie =
                        `preference_cookies=true; expires=${expiryDate.toUTCString()}; path=/; SameSite=Lax`;
                }
            }

            initializeAnalytics() {
                // Placeholder for analytics initialization
                console.log('Analytics initialized with user consent');

                // Example: Google Analytics or other tracking
                // gtag('consent', 'update', {
                //     'analytics_storage': 'granted'
                // });
            }

            showSuccessMessage(message) {
                // Create a temporary success message
                const successDiv = document.createElement('div');
                successDiv.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: #10b981;
                    color: white;
                    padding: 15px 20px;
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                    z-index: 1001;
                    font-weight: 500;
                    transform: translateX(100%);
                    transition: transform 0.3s ease;
                `;
                successDiv.textContent = message;

                document.body.appendChild(successDiv);

                // Animate in
                setTimeout(() => {
                    successDiv.style.transform = 'translateX(0)';
                }, 100);

                // Remove after 3 seconds
                setTimeout(() => {
                    successDiv.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        document.body.removeChild(successDiv);
                    }, 300);
                }, 3000);
            }

            // Method to check if specific cookie type is allowed
            isAllowed(cookieType) {
                const consentData = localStorage.getItem(this.cookieName);
                if (!consentData) return false;

                const data = JSON.parse(consentData);
                return data.preferences[cookieType] || false;
            }

            // Method to update consent (for future use)
            updateConsent(newPreferences) {
                this.cookiePreferences = {
                    ...this.cookiePreferences,
                    ...newPreferences
                };
                this.saveConsent();
            }
        }

        // Initialize cookie consent when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            new CookieConsent();
        });
    </script>

</body>

</html>
