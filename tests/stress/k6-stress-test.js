import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '20s', target: 50 },  // Ramp-up 50 siswa bersamaan
    { duration: '40s', target: 100 }, // Peak load 100 siswa bersamaan
    { duration: '20s', target: 0 },   // Ramp-down
  ],
  thresholds: {
    http_req_duration: ['p(95)<200'], // 95% request di bawah 200ms
    http_req_failed: ['rate<0.01'],   // Error rate < 1%
  },
};

const BASE_URL = __ENV.BASE_URL || 'http://127.0.0.1:8000';

export default function () {
  const resBoard = http.get(`${BASE_URL}/login`);
  check(resBoard, { 'login page 200': (r) => r.status === 200 });
  sleep(1);
}
