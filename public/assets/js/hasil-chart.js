// fungsi buat generate warna dari string (nama paslon)
function stringToColor(str, alpha = 0.7) {
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
        hash = str.charCodeAt(i) + ((hash << 5) - hash);
        hash |= 0; // Convert to 32bit integer
    }
    const r = (hash >> 16) & 255;
    const g = (hash >> 8) & 255;
    const b = hash & 255;
    return `rgba(${Math.abs(r)}, ${Math.abs(g)}, ${Math.abs(b)}, ${alpha})`;
}

//fungsi generateChart
function generateChart(idCanvas, labels, dataValues, tipeCart){
    const canvas = document.getElementById(idCanvas);

    // Generate Warna
    const backgroundColors = labels.map(label => stringToColor(label, 0.8));
    const data = {
        labels: labels,
        datasets: [{
            label: 'Hasil Perhitungan Suara',
            data: dataValues,
            backgroundColor: backgroundColors,
            borderWidth: 2,
            borderRadius: 5,
            borderSkipped: false,
        }]
    };

    // Destroy chart lama jika ada (cek property pada canvas element)
    if (canvas.chartInstance) {
        console.log('destroy chart dari canvas property');
        canvas.chartInstance.destroy();
    }

    // Config options
    const options = {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    color: "white",
                },
            }
        }
    };

    // Tipe bar membutuhkan axis scales, sedangkan pie/doughnut tidak
    if (tipeCart === 'bar') {
        options.scales = {
            x: {
                ticks: {
                    color: 'white',
                }
            },
            y: {
                ticks: {
                    color: 'white',
                },
                beginAtZero: true,
                precision: 0
            }
        };
    }

    // Buat chart baru dan simpan pada canvas element
    canvas.chartInstance = new Chart(canvas, {
        type: tipeCart,
        data: data,
        options: options
    });
}
