<table>
    <thead>
        <tr>
            <th>Nama GPAI</th>
            <th>Sekolah</th>
            <th>Nilai Rata-rata</th>
            <th>Upload Data Nilai</th>
            <th>Jumlah Siswa Berprestasi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->teacher_name }}</td>
                <td>{{ $data->nama_sekolah }}</td>
                <td>{{ $data->average_score }}</td>
                <td>{{ $data->link }}</td>
                <td>{{ $data->score_above_count }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
