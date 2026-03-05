import axios from "axios";

const client = axios.create({
  baseURL: rsvpmaker_rest.rest_url+'rsvpmaker/v1/',
  headers: {
    "Content-type": "application/json",
    'X-WP-Nonce': rsvpmaker_rest.nonce,
  },
  validateStatus: function (status) {
    return status < 400; // Resolve only if the status code is less than 400
  }
});

export function setupNonceInterceptor(nonce) {
  client.interceptors.request.use((config) => {
    config.headers['X-WP-Nonce'] = nonce;
    return config;
  });
}

export default client;