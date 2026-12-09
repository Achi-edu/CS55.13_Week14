const got = require('got');

const REST_URL =
  'https://dev-cs5513.pantheonsite.io/wp-json/twentytwentyfive-child/v1/foss-apps';

async function getPosts() {
  const response = await got(REST_URL, { json: true });
  return response.body;
}

export async function getSortedList() {
  const jsonObj = await getPosts();
  jsonObj.sort(function (a, b) {
    return a.title.localeCompare(b.title);
  });
  return jsonObj.map((item) => {
    return {
      id: item.ID.toString(),
      title: item.title,
      version: item.version,
      language: item.language,
      license: item.license,
      logo: item.logo,
    };
  });
}

export async function getAllIds() {
  const jsonObj = await getPosts();
  return jsonObj.map((item) => {
    return {
      params: {
        id: item.ID.toString(),
      },
    };
  });
}

export async function getData(id) {
  const jsonObj = await getPosts();
  const objReturned = jsonObj.filter((obj) => {
    return obj.ID.toString() === id;
  });
  if (objReturned.length === 0) {
    return {
      id: id,
      title: 'Not found',
      description: 'Not Found',
      version: '',
      language: '',
      license: '',
      homepage_url: '',
      logo: '',
    };
  } else {
    const item = objReturned[0];
    return {
      id: item.ID.toString(),
      title: item.title,
      description: item.description,
      version: item.version,
      language: item.language,
      license: item.license,
      homepage_url: item.homepage_url,
      logo: item.logo,
    };
  }
}
