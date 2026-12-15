import assert from 'node:assert/strict';
import test from 'node:test';
import servicePicker from '../../resources/js/service-picker.js';

const services = Array.from({ length: 11 }, (_, index) => ({
    service_id: index + 1,
    service_name: 'Service ' + (index + 1),
    price: '250.00',
}));

test('five services fit on one page, and later pages preserve selections', () => {
    const picker = servicePicker(services, [1]);
    picker.$refs = { serviceList: { scrollIntoView() {} } };
    assert.equal(picker.pageCount, 3);
    assert.equal(picker.visibleServices.length, 5);
    picker.changePage(2);
    assert.equal(picker.visibleServices[0].service_id, 6);
    picker.selectedIds.push('6');
    picker.changePage(3);
    assert.deepEqual(picker.visibleServices.map(service => service.service_id), [11]);
    picker.changePage(4);
    assert.equal(picker.page, 3);
    picker.changePage(1);
    assert.deepEqual(picker.selectedIds, ['1', '6']);
    assert.equal(servicePicker(services.slice(0, 5), []).pageCount, 1);
});

test('search is case insensitive and sorting works across filtered pages', () => {
    const picker = servicePicker(services, ['11']);
    picker.search = '  SERVICE ';
    assert.equal(picker.pageCount, 3);
    assert.equal(picker.visibleServices[0].service_id, 1);
    picker.sort = 'za';
    assert.equal(picker.visibleServices[0].service_id, 11);
    picker.search = 'no matches';
    assert.equal(picker.pageCount, 0);
    assert.deepEqual(picker.visibleServices, []);
    assert.deepEqual(picker.selectedIds, ['11']);
});
