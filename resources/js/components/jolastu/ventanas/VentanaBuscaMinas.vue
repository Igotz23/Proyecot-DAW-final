<template>
    <section
        class="z-10 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg flex flex-col bg-gradient-to-b from-[#c6d8f2] to-[#a1b8e6] border border-gray-600 shadow-[6px_6px_15px_rgba(0,0,0,0.5)]">
        <header class="flex justify-between rounded-t-lg h-9">
            <div class="flex items-center ml-2">
                <img :src="busca_minas" alt="alert-icon" class="h-5" />
                <div class="text-sm font-semibold ml-1">Mina Bilatzailea</div>
            </div>
            <div class="flex items-start h-auto">
                <button
                    class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold"
                    @click="closeWindowBuscaMinas">
                    x
                </button>
            </div>
        </header>
        <div class="flex flex-grow flex-col items-center justify-center bg-gray-300 mx-2 mb-2 rounded-md">
            <div
                class="bg-gray-400 border-2 border-gray-700 shadow-inner rounded-md p-2 flex items-center justify-between w-[390px] mb-2">
                <div class="bg-black text-red-500 font-mono text-xl px-2 py-1 rounded">
                    {{ banderas.toString().padStart(3, '0') }}
                </div>

                <button @click="resetGame" v-if="gameover === false && win === false"
                    class="bg-gray-300 border border-gray-600 px-2 py-1 text-xl rounded shadow-inner">😃</button>
                <button @click="resetGame" v-if="win === true"
                    class="bg-gray-300 border border-gray-600 px-2 py-1 text-xl rounded shadow-inner">😎</button>
                <button @click="resetGame" v-if="gameover === true"
                    class="bg-gray-300 border border-gray-600 px-2 py-1 text-xl rounded shadow-inner">😵‍💫</button>

                <div class="bg-black text-red-500 font-mono text-xl px-2 py-1 rounded">
                    {{ contador.toString().padStart(3, '0') }}
                </div>
            </div>

            <div class="grid grid-cols-12 gap-0 border border-gray-700 bg-gray-300 shadow-lg">
                <div v-for="(cell, index) in board" :key="index" @click="revealCell(index)"
                    @contextmenu.prevent="toggleFlag(index)"
                    class="w-8 h-8 flex items-center justify-center text-lg font-bold border border-gray-500 cursor-pointer"
                    :class="getCellClass(cell)">
                    {{ getCellContent(cell) }}
                </div>
            </div>
        </div>

    </section>

</template>

<script setup>
import { ref, onMounted } from 'vue';

const emit = defineEmits(['close']);

const closeWindowBuscaMinas = () => {
    emit('close');
};

const busca_minas = "/media/jolastu/busca_minas.png"

const rows = 12;
const cols = 12;
const mineCount = 23;
const banderas = ref(23);
const contador = ref(0);
const gameover = ref(false)
const win = ref(false)
const board = ref([]);

const getNeighbors = (index) => {
    const x = index % cols;
    const y = Math.floor(index / cols);
    const neighbors = [];
    for (let dx = -1; dx <= 1; dx++) {
        for (let dy = -1; dy <= 1; dy++) {
            if (dx === 0 && dy === 0) continue;
            const nx = x + dx;
            const ny = y + dy;
            if (nx >= 0 && nx < cols && ny >= 0 && ny < rows) {
                neighbors.push(ny * cols + nx);
            }
        }
    }
    return neighbors;
};

const intervalId = ref(null);

const iniciarContador = () => {
    if (intervalId.value) return;

    intervalId.value = setInterval(() => {
        if (!gameover.value && !win.value) {
            contador.value++;
        } else {
            clearInterval(intervalId.value);
            intervalId.value = null;
        }
    }, 1000);
};

const resetGame = () => {
    generateBoard();
    contador.value = 0;
    banderas.value = 23;
    gameover.value = false;
    win.value = false;

    if (intervalId.value) {
        clearInterval(intervalId.value);
        intervalId.value = null;
    }

    iniciarContador(); 
};


const generateBoard = () => {
    const newBoard = Array(rows * cols).fill().map(() => ({
        isMine: false,
        revealed: false,
        flagged: false,
        adjacentMines: 0
    }));

    let minesPlaced = 0;
    while (minesPlaced < mineCount) {
        const index = Math.floor(Math.random() * newBoard.length);
        if (!newBoard[index].isMine) {
            newBoard[index].isMine = true;
            minesPlaced++;
        }
    }

    newBoard.forEach((cell, index) => {
        if (!cell.isMine) {
            cell.adjacentMines = getNeighbors(index).filter(i => newBoard[i].isMine).length;
        }
    });

    board.value = newBoard;
};

const revealCellRecursive = (index) => {
    const cell = board.value[index];
    if (cell.revealed || cell.flagged) return; 

    cell.revealed = true;

    if (cell.adjacentMines > 0) return;

    const neighbors = getNeighbors(index); 
    neighbors.forEach(neighborIndex => revealCellRecursive(neighborIndex));
};

const checkWin = () => {
    const allCellsRevealed = board.value.every(cell => {
        return cell.revealed || cell.isMine;
    });

    if (allCellsRevealed) {
        win.value = true
        board.value.forEach(cell => cell.revealed = true);
    }
};

const revealCell = (index) => {
    const cell = board.value[index];
    if (cell.revealed || cell.flagged) return; 

    if (cell.isMine) {
        board.value.forEach(cell => cell.revealed = true);
        gameover.value = true
        contador
    } else {
        revealCellRecursive(index);
        checkWin();

    }
};

const toggleFlag = (index) => {
    if (board.value[index].revealed) return;

    if (board.value[index].flagged) {
        board.value[index].flagged = false;
        banderas.value++; 
    } else {
        if (banderas.value > 0) { 
            board.value[index].flagged = true;
            banderas.value--; 
        }
    }
};



const getCellClass = (cell) => {
    if (cell.revealed) {
        if (win.value) {
            return cell.isMine ? 'bg-green-600 text-white' : 'bg-gray-400 shadow-inner';
        } else if (gameover.value) {
            return cell.isMine ? 'bg-red-600 text-white' : 'bg-gray-400 shadow-inner';
        }

        const numberColors = [
            '',                         
            'text-blue-500',              
            'text-green-500',             
            'text-red-500',              
            'text-purple-500',           
            'text-orange-500',            
            'text-teal-500',              
            'text-gray-700',           
            'text-black'                 
        ];

        return `bg-gray-400 shadow-inner ${numberColors[cell.adjacentMines] || ''} font-bold`;
    } else {
        return 'bg-gray-300 hover:bg-gray-400 active:bg-gray-500 shadow border-2 border-gray-500';
    }
};



const getCellContent = (cell) => {
    if (cell.flagged) return '🚩';
    if (!cell.revealed) return '';
    if (win.value === true && cell.isMine) return '🚩';
    if (cell.isMine) return '💣';
    return cell.adjacentMines || '';
};

generateBoard();

onMounted(async () => {
    iniciarContador();
});
</script>
