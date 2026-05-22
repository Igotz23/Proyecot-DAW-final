<template>
    <section v-if="dificultad == 'facil'"
        class="flex flex-grow bg-gray-100  justify-around items-center mx-2 mb-2 border border-gray-400">
        <div class="grid gap-1 p-1">
            <!-- Fila 1 -->
            <div class="grid grid-cols-3 gap-1">
                <div></div>
                <div></div>
                <div class="w-11 h-11 flex items-center justify-center font-bold">2.</div>
            </div>

            <!-- Fila 2 -->
            <div class="grid grid-cols-3 gap-1">
                <div class="w-11 h-11 flex items-center justify-center font-bold">1.</div>
                <div></div>
                <input type="text" maxlength="1" v-model="O_OGIA" :readonly="ogia_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="ogia"
                    :class="ogia_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- Fila 3 -->
            <div class="grid grid-cols-3 gap-1">
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="bero"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="B_BUG_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="B_BERO"
                    :readonly="B_BUG_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra=""
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="U_BUG_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="U_BUG"
                    :readonly="U_BUG_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="ogia"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="G_BUG_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="G_OGIA"
                    :readonly="G_BUG_correcto" />
            </div>

            <!-- Fila 4 -->
            <div class="grid grid-cols-3 gap-1">
                <input type="text" maxlength="1" v-model="E_BERO" :readonly="bero_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="bero"
                    :class="bero_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>

                <input type="text" maxlength="1" v-model="I_OGIA" :readonly="ogia_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="ogia"
                    :class="ogia_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />

            </div>

            <!-- Fila 5 -->
            <div class="grid grid-cols-3 gap-1">
                <input type="text" maxlength="1" v-model="R_BERO" :readonly="bero_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="bero"
                    :class="bero_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>

                <input type="text" maxlength="1" v-model="A_OGIA" :readonly="ogia_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="ogia"
                    :class="ogia_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- Fila 6 -->
            <div class="grid grid-cols-3 gap-1">
                <input type="text" maxlength="1" v-model="O_BERO" :readonly="bero_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="bero"
                    :class="bero_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
            </div>
        </div>
        <!-- Pistas del crucigrama -->
        <div class="ml-6 p-4 bg-white rounded-lg shadow-md border border-gray-300 w-84">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Pistak:</h3>
            <ul class="list-disc list-inside text-gray-600">
                <li :class="bero_correcto ? 'line-through' : ''"><strong>1.</strong> Tenperatura altukoa</li>
                <li :class="ogia_correcto ? 'line-through' : ''"><strong>2.</strong> Irina eta ura nahastu eta labean
                    sartu</li>
            </ul>
            <button @click="solucionar"
                class="mt-4 w-full bg-blue-500 text-white font-bold py-2 rounded-md shadow-md hover:bg-blue-600 transition">Asmatu
            </button>
        </div>

    </section>
    <section v-if="dificultad == 'medio'"
        class="flex flex-grow bg-gray-100  justify-around items-center mx-2 mb-2 border border-gray-400">
        <div class="grid gap-1 p-1">
            <!-- Fila 1 -->
            <div class="grid grid-cols-6 gap-1">
                <div></div>
                <div class="w-11 h-11 flex items-center justify-center font-bold">2.</div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>

            <!-- Fila 2 -->
            <div class="grid grid-cols-6 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="L_LUZERA" :readonly="luzera_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="luzera"
                    :class="luzera_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>

            <!-- Fila 3 -->
            <div class="grid grid-cols-6 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="U_LUZERA" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="luzera"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />
                <div></div>
                <div></div>
                <div class="w-11 h-11 flex items-center justify-center font-bold">4.</div>
                <div></div>
            </div>

            <!-- Fila 4 -->
            <div class="grid grid-cols-6 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="Z_LUZERA" :readonly="luzera_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="luzera"
                    :class="luzera_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
                <input type="text" maxlength="1" v-model="P_PASEOA" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="paseoa"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />
                <div></div>
            </div>

            <!-- Fila 5 -->
            <div class="grid grid-cols-6 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="E_LUZERA" :readonly="luzera_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="luzera"
                    :class="luzera_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div class="w-11 h-11 flex items-center justify-center font-bold">3.</div>
                <input type="text" maxlength="1" v-model="A_PASEOA" :readonly="paseoa_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="paseoa"
                    :class="paseoa_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
            </div>

            <!-- Fila 6 -->
            <div class="grid grid-cols-6 gap-1">
                <div class="w-11 h-11 flex items-center justify-center font-bold">1.</div>
                <input type="text" maxlength="1" v-model="R_LUZERA" :readonly="luzera_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="luzera"
                    :class="luzera_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <input type="text" maxlength="1" v-model="I_IKASI" :readonly="ikasi_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="ikasi"
                    :class="ikasi_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <input type="text" maxlength="1" v-model="S_PASEOA" :readonly="paseoa_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="paseoa"
                    :class="paseoa_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
            </div>

            <!-- Fila 7 (HACKER) -->
            <div class="grid grid-cols-6 gap-1">
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="heldu"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="H_HACKER_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="H_HELDU"
                    :readonly="H_HACKER_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="luzera"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="A_HACKER_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="A_LUZERA"
                    :readonly="A_HACKER_correcto" />
                <input type="text" maxlength="1"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="C_HACKER_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="C"
                    :readonly="C_HACKER_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="ikasi"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="K_HACKER_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="K_IKASI"
                    :readonly="K_HACKER_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="paseoa"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="E_HACKER_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="E_PASEOA"
                    :readonly="E_HACKER_correcto" />
                <input type="text" maxlength="1"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="R_HACKER_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="R"
                    :readonly="R_HACKER_correcto" />
            </div>

            <!-- Fila 8 -->
            <div class="grid grid-cols-6 gap-1">
                <input type="text" maxlength="1" v-model="E_HELDU" :readonly="heldu_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="heldu"
                    :class="heldu_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
                <input type="text" maxlength="1" v-model="A_IKASI" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="ikasi"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />
                <input type="text" maxlength="1" v-model="O_PASEOA" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="paseoa" :class="paseoa_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
            </div>

            <!-- Fila 9 -->
            <div class="grid grid-cols-6 gap-1">
                <input type="text" maxlength="1" v-model="L_HELDU" :readonly="heldu_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="heldu"
                    :class="heldu_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
                <input type="text" maxlength="1" v-model="S_IKASI" :readonly="ikasi_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="ikasi"
                    :class="ikasi_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shado w-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <input type="text" maxlength="1" v-model="A2_PASEOA" :readonly="paseoa_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="paseoa"
                    :class="paseoa_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
            </div>

            <!-- Fila 10 -->
            <div class="grid grid-cols-6 gap-1">
                <input type="text" maxlength="1" v-model="D_HELDU" :readonly="heldu_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="heldu"
                    :class="heldu_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
                <input type="text" maxlength="1" v-model="I2_IKASI" :readonly="ikasi_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="ikasi"
                    :class="ikasi_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
            </div>
            <div class="grid grid-cols-6 gap-1">
                <input type="text" maxlength="1" v-model="U_HELDU" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="heldu"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>
        <!-- Pistas del crucigrama -->
        <div class="ml-6 p-4 bg-white rounded-lg shadow-md border border-gray-300 w-84">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Pistak:</h3>
            <ul class="list-disc list-inside text-gray-600">
                <li :class="heldu_correcto ? 'line-through' : ''"><strong>1.</strong> Toki batera ailegatzea</li>
                <li :class="luzera_correcto ? 'line-through' : ''"><strong>2.</strong> Bi punturen arteko distantziari
                </li>
                <li :class="ikasi_correcto ? 'line-through' : ''"><strong>3.</strong> Gauza gehiago ezagutzen zaiatzea
                </li>
                <li :class="paseoa_correcto ? 'line-through' : ''"><strong>4.</strong> Kanpoan ibiltzeko egin den bidea
                </li>
            </ul>
            <button @click="solucionar"
                class="mt-4 w-full bg-blue-500 text-white font-bold py-2 rounded-md shadow-md hover:bg-blue-600 transition">Asmatu
            </button>
        </div>


    </section>
    <section v-if="dificultad == 'dificil'"
        class="flex flex-grow bg-gray-100  justify-around items-center mx-2 mb-2 border border-gray-400">
        <div class="grid gap-1 p-1">
            <!-- Fila 1 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div class="w-11 h-11 flex items-center justify-center font-bold">6.</div>
            </div>

            <!-- Fila 2 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div class="w-11 h-11 flex items-center justify-center font-bold">4.</div>
                <div></div>
                <div></div>
                <input type="text" maxlength="1" v-model="K_KANTA" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="kanta"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />

            </div>

            <!-- Fila 3 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <div></div>
                <div class="w-11 h-11 flex items-center justify-center font-bold">2.</div>
                <div class="w-11 h-11 flex items-center justify-center font-bold">3.</div>
                <div></div>
                <input type="text" maxlength="1" v-model="G_GORRIA" :readonly="gorria_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="gorria"
                    :class="gorria_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
                <input type="text" maxlength="1" v-model="A_KANTA" :readonly="kanta_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="kanta"
                    :class="kanta_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
            </div>

            <!-- Fila 4 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <div class="w-11 h-11 flex items-center justify-center font-bold">1.</div>
                <input type="text" maxlength="1" v-model="B_BESOA" :readonly="besoa_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="besoa"
                    :class="besoa_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <input type="text" maxlength="1" v-model="T_TETRIS" :readonly="tetris_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="tetris"
                    :class="tetris_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <input type="text" maxlength="1" v-model="O_GORRIA" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="gorria"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />
                <div class="w-11 h-11 flex items-center justify-center font-bold">5.</div>
                <div></div>
                <input type="text" maxlength="1" v-model="N_KANTA" :readonly="kanta_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="kanta"
                    :class="kanta_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- Fila 5 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="B_BIRIBIL" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="biribil"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />
                <input type="text" maxlength="1" v-model="E_BESOA" :readonly="besoa_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="besoa"
                    :class="besoa_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <input type="text" maxlength="1" v-model="E_TETRIS" :readonly="tetris_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="tetris"
                    :class="tetris_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <input type="text" maxlength="1" v-model="R_GORRIA" :readonly="gorria_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="gorria"
                    :class="gorria_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />

                <input type="text" maxlength="1" v-model="Z_ZIKINA" :readonly="zikina_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="zikina"
                    :class="zikina_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <input type="text" maxlength="1" v-model="T_KANTA" :readonly="kanta_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="kanta"
                    :class="kanta_correcto ? 'bg-gray-300' : 'bg-white'"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />

            </div>
            <!-- Fila 7 (MISTERIOA) -->
            <div class="grid grid-cols-9 gap-1">
                <input type="text" maxlength="1"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="M_MISTERIO_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="M"
                    :readonly="M_MISTERIO_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="biribil"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="I_MISTERIO_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="I_BIRIBIL"
                    :readonly="I_MISTERIO_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="besoa"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="S_MISTERIO_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="S_BESOA"
                    :readonly="S_MISTERIO_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="tetris"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="T_MISTERIO_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="T2_TETRIS"
                    :readonly="T_MISTERIO_correcto" />
                <input type="text" maxlength="1"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="E_MISTERIO_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="E"
                    :readonly="E_MISTERIO_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="gorria"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="R_MISTERIO_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="R2_GORRIA"
                    :readonly="R_MISTERIO_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="zikina"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="I2_MISTERIO_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="I_ZIKINA"
                    :readonly="I2_MISTERIO_correcto" />
                <input type="text" maxlength="1"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="O_MISTERIO_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="O"
                    :readonly="O_MISTERIO_correcto" />
                <input type="text" maxlength="1" @keyup.enter="focusNextInput" ref="inputs" data-palabra="kanta"
                    class="border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="A_MISTERIO_correcto ? 'bg-green-300' : 'bg-orange-300'" v-model="A2_KANTA"
                    :readonly="A_MISTERIO_correcto" />
            </div>

            <!-- Fila 6 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="R_BIRIBIL" :readonly="biribil_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="biribil"
                    :class="biribil_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <input type="text" maxlength="1" v-model="O_BESOA" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="besoa"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />
                <input type="text" maxlength="1" v-model="R_TETRIS" :readonly="tetris_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="tetris"
                    :class="tetris_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <input type="text" maxlength="1" v-model="I_GORRIA" :readonly="gorria_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="gorria"
                    :class="gorria_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <input type="text" maxlength="1" v-model="K_ZIKINA" :readonly="zikina_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="zikina"
                    :class="zikina_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>

            </div>

            <!-- Fila 8 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="I2_BIRIBIL" :readonly="biribil_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="biribil"
                    :class="biribil_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <input type="text" maxlength="1" v-model="A_BESOA" :readonly="besoa_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="besoa"
                    :class="besoa_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <input type="text" maxlength="1" v-model="I_TETRIS" :readonly="tetris_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="tetris"
                    :class="tetris_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <input type="text" maxlength="1" v-model="A_GORRIA" :readonly="gorria_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="gorria"
                    :class="gorria_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <input type="text" maxlength="1" v-model="I2_ZIKINA" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="zikina"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />
                <div></div>
                <div></div>
            </div>

            <!-- Fila 9 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="B2_BIRIBIL" :readonly="biribil_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="biribil"
                    :class="biribil_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <input type="text" maxlength="1" v-model="S_TETRIS" @keyup.enter="focusNextInput" ref="inputs"
                    data-palabra="tetris"
                    class="bg-gray-300 border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    readonly />
                <div></div>
                <div></div>
                <input type="text" maxlength="1" v-model="N_ZIKINA" :readonly="zikina_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="zikina"
                    :class="zikina_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
            </div>

            <!-- Fila 10 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="I3_BIRIBIL" :readonly="biribil_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="biribil"
                    :class="biribil_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <input type="text" maxlength="1" v-model="A_ZIKINA" :readonly="zikina_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="zikina"
                    :class="zikina_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
            </div>
            <!-- Fila 11 -->
            <div class="grid grid-cols-9 gap-1">
                <div></div>
                <input type="text" maxlength="1" v-model="L_BIRIBIL" :readonly="biribil_correcto"
                    @keyup.enter="focusNextInput" ref="inputs" data-palabra="biribil"
                    :class="biribil_correcto ? 'bg-gray-300' : 'bg-white'"
                    class=" border border-gray-400 text-center w-12 h-12 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>
        <!-- Pistas del crucigrama -->
        <div class="ml-6 p-4 bg-white rounded-lg shadow-md border border-gray-300 w-84">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Pistak:</h3>
            <ul class="list-disc list-inside text-gray-600">
                <li :class="biribil_correcto ? 'line-through' : ''"><strong>1.</strong> Zirkulu baten forma</li>
                <li :class="besoa_correcto ? 'line-through' : ''"><strong>2.</strong> Gorputzaren enborraren aldeetan
                    duzuna</li>
                <li :class="tetris_correcto ? 'line-through' : ''"><strong>3.</strong> 1984 urtean sortu zen forma
                    ezberdineko bloke jolasa</li>
                <li :class="gorria_correcto ? 'line-through' : ''"><strong>4.</strong> Ortzadarraren lehenengo kolorea
                </li>
                <li :class="zikina_correcto ? 'line-through' : ''"><strong>5.</strong> Garbia ez dena</li>
                <li :class="kanta_correcto ? 'line-through' : ''"><strong>6.</strong> Abestea esateko beste modu bat
                </li>

            </ul>
            <button @click="solucionar" :disabled="disabled"
                class="mt-4 w-full bg-blue-500 text-white font-bold py-2 rounded-md shadow-md hover:bg-blue-600 transition">Asmatu
            </button>
        </div>

    </section>
    <div v-if="win"
        class="bg-opacity-55 backdrop-blur-xs bg-gradient-to-b from-[#c6d8f2] to-[#a1b8e6] border border-gray-600 shadow-[6px_6px_15px_rgba(0,0,0,0.5)] w-2/5 h-2/5 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg flex flex-col">
        <header class="text-black flex justify-between rounded-t-lg h-9">
            <div class="flex items-center ml-3">

            </div>
            <div class="flex ">
                <img src="" alt="" class="h-5 mr-2">
                <button
                    class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold">
                    x
                </button>
            </div>
        </header>
        <div class="flex flex-1 mx-2 mb-2 border border-gray-400 items-center justify-center bg-green-100">
            <p class="text-5xl text-green-500 font-semibold text-center p-2 ">
                Deszifratu duzu!
            </p>
        </div>
    </div>

</template>
<script setup>
import { useProgresoPruebasStore } from "../../../stores/progresoPruebasStore";
import { usePruebasStore } from "../../../stores/pruebasStore";
import { usePartidaStore } from "../../../stores/partidaStore";

import { useSonidosStore } from "../../../stores/sonidosStore";
import confetti from 'canvas-confetti';

import { ref, watch, nextTick } from 'vue';

const emit = defineEmits(['close', 'openWindowDescarga', 'openWindowMultimedia', 'openWindowPistas']);

const props = defineProps({
    ethernet: {
        type: Boolean,
        default: '',
    },
});

const pruebas = usePruebasStore();
const partida = usePartidaStore();
const progresoPruebas = useProgresoPruebasStore();
const sonidos = useSonidosStore();

const prueba_id = partida.gurutzegrama_id
const dificultad = partida.dificultad

const disabled = ref(false)

const SOLUZIOA = pruebas.getSolucionPrueba(prueba_id);

const inputs = ref([]);

const win = ref(false)

// FACIL

const U_BUG = ref("");

const BERO = "BERO";
const B_BERO = ref("");
const E_BERO = ref("");
const R_BERO = ref("");
const O_BERO = ref("");

const OGIA = "OGIA";
const O_OGIA = ref("");
const G_OGIA = ref("");
const I_OGIA = ref("");
const A_OGIA = ref("");

const B_BUG_correcto = ref(false);
const U_BUG_correcto = ref(false);
const G_BUG_correcto = ref(false);

const bero_correcto = ref(false);
const ogia_correcto = ref(false);

//MEDIO

const C = ref("");
const R = ref("");

const HELDU = "HELDU";
const H_HELDU = ref("");
const E_HELDU = ref("");
const L_HELDU = ref("");
const D_HELDU = ref("");
const U_HELDU = ref("U");

const LUZERA = "LUZERA";
const L_LUZERA = ref("");
const U_LUZERA = ref("U");
const Z_LUZERA = ref("");
const E_LUZERA = ref("");
const R_LUZERA = ref("");
const A_LUZERA = ref("");

const IKASI = "IKASI";
const I_IKASI = ref("");
const K_IKASI = ref("");
const A_IKASI = ref("A");
const S_IKASI = ref("");
const I2_IKASI = ref("");

const PASEOA = "PASEOA";
const P_PASEOA = ref("P");
const A_PASEOA = ref("");
const S_PASEOA = ref("");
const E_PASEOA = ref("");
const O_PASEOA = ref("");
const A2_PASEOA = ref("");

const H_HACKER_correcto = ref(false);
const A_HACKER_correcto = ref(false);
const C_HACKER_correcto = ref(false);
const K_HACKER_correcto = ref(false);
const E_HACKER_correcto = ref(false);
const R_HACKER_correcto = ref(false);

const luzera_correcto = ref(false);
const ikasi_correcto = ref(false);
const heldu_correcto = ref(false);
const paseoa_correcto = ref(false);


//DICIFIL

const M = ref("M");
const E = ref("");
const O = ref("");

const BIRIBIL = "BIRIBIL";
const B_BIRIBIL = ref("B");
const I_BIRIBIL = ref("");
const R_BIRIBIL = ref("");
const I2_BIRIBIL = ref("");
const B2_BIRIBIL = ref("");
const I3_BIRIBIL = ref("");
const L_BIRIBIL = ref("");

const BESOA = "BESOA";
const B_BESOA = ref("");
const E_BESOA = ref("");
const S_BESOA = ref("");
const O_BESOA = ref("O");
const A_BESOA = ref("");

const TETRIS = "TETRIS";
const T_TETRIS = ref("");
const E_TETRIS = ref("");
const T2_TETRIS = ref("");
const R_TETRIS = ref("");
const I_TETRIS = ref("");
const S_TETRIS = ref("S");

const GORRIA = "GORRIA";
const G_GORRIA = ref("");
const O_GORRIA = ref("O");
const R_GORRIA = ref("");
const R2_GORRIA = ref("");
const I_GORRIA = ref("");
const A_GORRIA = ref("");

const ZIKINA = "ZIKINA";
const Z_ZIKINA = ref("");
const I_ZIKINA = ref("");
const K_ZIKINA = ref("");
const I2_ZIKINA = ref("I");
const N_ZIKINA = ref("");
const A_ZIKINA = ref("");

const KANTA = "KANTA";
const K_KANTA = ref("K");
const A_KANTA = ref("");
const N_KANTA = ref("");
const T_KANTA = ref("");
const A2_KANTA = ref("");

const M_MISTERIO_correcto = ref(false);
const I_MISTERIO_correcto = ref(false);
const S_MISTERIO_correcto = ref(false);
const T_MISTERIO_correcto = ref(false);
const E_MISTERIO_correcto = ref(false);
const R_MISTERIO_correcto = ref(false);
const I2_MISTERIO_correcto = ref(false);
const O_MISTERIO_correcto = ref(false);
const A_MISTERIO_correcto = ref(false);

const biribil_correcto = ref(false);
const besoa_correcto = ref(false);
const tetris_correcto = ref(false);
const gorria_correcto = ref(false);
const zikina_correcto = ref(false);
const kanta_correcto = ref(false);

watch(heldu_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(luzera_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(ikasi_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(paseoa_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(bero_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(ogia_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(tetris_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(besoa_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(gorria_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(kanta_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(zikina_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});

watch(biribil_correcto, (newVal, oldVal) => {
    if (newVal === true && oldVal === false) {
        sonidos.play("lapiz");
    }
});


// confeti
const celebrar = () => {
    sonidos.play("victoria");
    confetti({
        particleCount: 100,
        angle: 90,
        spread: 45,
        origin: { x: 0.5, y: 0.5 }
    });
};


//cambiar de imput en la palabra que toque
const focusNextInput = (event) => {
    inputs.value = document.querySelectorAll('input');

    const currentInput = event.target;
    const palabraActual = currentInput.dataset.palabra;

    const inputsMismaPalabra = Array.from(inputs.value).filter(
        (input) => input.dataset.palabra === palabraActual && !input.readOnly
    );

    const currentIndex = inputsMismaPalabra.indexOf(currentInput);

    if (currentIndex !== -1 && currentIndex < inputsMismaPalabra.length - 1) {
        let nextIndex = currentIndex + 1;

        while (
            nextIndex < inputsMismaPalabra.length &&
            inputsMismaPalabra[nextIndex].readOnly
        ) {
            nextIndex++;
        }

        if (nextIndex < inputsMismaPalabra.length) {
            nextTick(() => {
                inputsMismaPalabra[nextIndex].focus();
            });
        }
    }
};

// metodo de comprobar las palabras correctas y de la palabra en naranja
const solucionar = () => {

    const soluzioa = SOLUZIOA.split("");

    const bero = BERO.split("");
    const ogia = OGIA.split("");

    const heldu = HELDU.split("");
    const luzera = LUZERA.split("");
    const ikasi = IKASI.split("");
    const paseoa = PASEOA.split("");

    const biribil = BIRIBIL.split("");
    const besoa = BESOA.split("");
    const tetris = TETRIS.split("");
    const gorria = GORRIA.split("");
    const zikina = ZIKINA.split("");
    const kanta = KANTA.split("");

    bero_correcto.value =
        B_BERO.value.toUpperCase() === soluzioa[0] &&
        E_BERO.value.toUpperCase() === bero[1] &&
        R_BERO.value.toUpperCase() === bero[2] &&
        O_BERO.value.toUpperCase() === bero[3];

    ogia_correcto.value =
        O_OGIA.value.toUpperCase() === ogia[0] &&
        G_OGIA.value.toUpperCase() === soluzioa[2] &&
        I_OGIA.value.toUpperCase() === ogia[2] &&
        A_OGIA.value.toUpperCase() === ogia[3];

    heldu_correcto.value =
        H_HELDU.value.toUpperCase() === soluzioa[0] &&
        E_HELDU.value.toUpperCase() === heldu[1] &&
        L_HELDU.value.toUpperCase() === heldu[2] &&
        D_HELDU.value.toUpperCase() === heldu[3] &&
        U_HELDU.value.toUpperCase() === heldu[4];

    luzera_correcto.value =
        L_LUZERA.value.toUpperCase() === luzera[0] &&
        U_LUZERA.value.toUpperCase() === luzera[1] &&
        Z_LUZERA.value.toUpperCase() === luzera[2] &&
        E_LUZERA.value.toUpperCase() === luzera[3] &&
        R_LUZERA.value.toUpperCase() === luzera[4] &&
        A_LUZERA.value.toUpperCase() === soluzioa[1];

    ikasi_correcto.value =
        I_IKASI.value.toUpperCase() === ikasi[0] &&
        K_IKASI.value.toUpperCase() === soluzioa[3] &&
        A_IKASI.value.toUpperCase() === ikasi[2] &&
        S_IKASI.value.toUpperCase() === ikasi[3] &&
        I2_IKASI.value.toUpperCase() === ikasi[4];

    paseoa_correcto.value =
        P_PASEOA.value.toUpperCase() === paseoa[0] &&
        A_PASEOA.value.toUpperCase() === paseoa[1] &&
        S_PASEOA.value.toUpperCase() === paseoa[2] &&
        E_PASEOA.value.toUpperCase() === soluzioa[4] &&
        O_PASEOA.value.toUpperCase() === paseoa[4] &&
        A2_PASEOA.value.toUpperCase() === paseoa[5];


    biribil_correcto.value =
        B_BIRIBIL.value.toUpperCase() === biribil[0] &&
        I_BIRIBIL.value.toUpperCase() === soluzioa[1] &&
        R_BIRIBIL.value.toUpperCase() === biribil[2] &&
        I2_BIRIBIL.value.toUpperCase() === biribil[3] &&
        B2_BIRIBIL.value.toUpperCase() === biribil[4] &&
        I3_BIRIBIL.value.toUpperCase() === biribil[5] &&
        L_BIRIBIL.value.toUpperCase() === biribil[6];

    besoa_correcto.value =
        B_BESOA.value.toUpperCase() === besoa[0] &&
        E_BESOA.value.toUpperCase() === besoa[1] &&
        S_BESOA.value.toUpperCase() === soluzioa[2] &&
        O_BESOA.value.toUpperCase() === besoa[3] &&
        A_BESOA.value.toUpperCase() === besoa[4];

    tetris_correcto.value =
        T_TETRIS.value.toUpperCase() === tetris[0] &&
        E_TETRIS.value.toUpperCase() === tetris[1] &&
        T2_TETRIS.value.toUpperCase() === soluzioa[3] &&
        R_TETRIS.value.toUpperCase() === tetris[3] &&
        I_TETRIS.value.toUpperCase() === tetris[4] &&
        S_TETRIS.value.toUpperCase() === tetris[5];

    gorria_correcto.value =
        G_GORRIA.value.toUpperCase() === gorria[0] &&
        O_GORRIA.value.toUpperCase() === gorria[1] &&
        R_GORRIA.value.toUpperCase() === gorria[2] &&
        R2_GORRIA.value.toUpperCase() === soluzioa[5] &&
        I_GORRIA.value.toUpperCase() === gorria[4] &&
        A_GORRIA.value.toUpperCase() === gorria[5];

    zikina_correcto.value =
        Z_ZIKINA.value.toUpperCase() === zikina[0] &&
        I_ZIKINA.value.toUpperCase() === soluzioa[1] &&
        K_ZIKINA.value.toUpperCase() === zikina[2] &&
        I2_ZIKINA.value.toUpperCase() === zikina[3] &&
        N_ZIKINA.value.toUpperCase() === zikina[4] &&
        A_ZIKINA.value.toUpperCase() === zikina[5];

    kanta_correcto.value =
        K_KANTA.value.toUpperCase() === kanta[0] &&
        A_KANTA.value.toUpperCase() === kanta[1] &&
        N_KANTA.value.toUpperCase() === kanta[2] &&
        T_KANTA.value.toUpperCase() === kanta[3] &&
        A2_KANTA.value.toUpperCase() === soluzioa[8];

    B_BUG_correcto.value = B_BERO.value.toUpperCase() === soluzioa[0];
    U_BUG_correcto.value = U_BUG.value.toUpperCase() === soluzioa[1];
    G_BUG_correcto.value = G_OGIA.value.toUpperCase() === soluzioa[2];

    H_HACKER_correcto.value = H_HELDU.value.toUpperCase() === soluzioa[0];
    A_HACKER_correcto.value = A_LUZERA.value.toUpperCase() === soluzioa[1];
    C_HACKER_correcto.value = C.value.toUpperCase() === soluzioa[2];
    K_HACKER_correcto.value = K_IKASI.value.toUpperCase() === soluzioa[3];
    E_HACKER_correcto.value = E_PASEOA.value.toUpperCase() === soluzioa[4];
    R_HACKER_correcto.value = R.value.toUpperCase() === soluzioa[5];

    M_MISTERIO_correcto.value = M.value.toUpperCase() === soluzioa[0];
    I_MISTERIO_correcto.value = I_BIRIBIL.value.toUpperCase() === soluzioa[1];
    S_MISTERIO_correcto.value = S_BESOA.value.toUpperCase() === soluzioa[2];
    T_MISTERIO_correcto.value = T2_TETRIS.value.toUpperCase() === soluzioa[3];
    E_MISTERIO_correcto.value = E.value.toUpperCase() === soluzioa[4];
    R_MISTERIO_correcto.value = R2_GORRIA.value.toUpperCase() === soluzioa[5];
    I2_MISTERIO_correcto.value = I_ZIKINA.value.toUpperCase() === soluzioa[6];
    O_MISTERIO_correcto.value = O.value.toUpperCase() === soluzioa[7];
    A_MISTERIO_correcto.value = A2_KANTA.value.toUpperCase() === soluzioa[8];

    if (SOLUZIOA == "HACKER") {
        if (H_HACKER_correcto.value == true && A_HACKER_correcto.value == true && C_HACKER_correcto.value == true && K_HACKER_correcto.value == true &&
            E_HACKER_correcto.value == true && R_HACKER_correcto.value == true) {
            win.value = true
            disabled.value = true
            celebrar();
            setTimeout(() => {
                progresoPruebas.completarPrueba(prueba_id);
                emit('close');
            }, 5000);
        }
    } else if (SOLUZIOA == "BUG") {
        if (B_BUG_correcto.value == true && U_BUG_correcto.value == true && G_BUG_correcto.value) {
            win.value = true
            disabled.value = true

            celebrar();
            setTimeout(() => {
                progresoPruebas.completarPrueba(prueba_id);
                emit('close');
            }, 5000);
        }
    } else {
        if (M_MISTERIO_correcto.value == true && I_MISTERIO_correcto.value == true && S_MISTERIO_correcto.value == true && T_MISTERIO_correcto.value == true &&
            E_MISTERIO_correcto.value == true && R_MISTERIO_correcto.value == true && I2_MISTERIO_correcto.value == true && O_MISTERIO_correcto.value == true && A_MISTERIO_correcto.value == true) {
            win.value = true
            disabled.value = true

            celebrar();
            setTimeout(() => {
                progresoPruebas.completarPrueba(prueba_id);
                emit('close');
            }, 5000);
        }
    }
};



</script>